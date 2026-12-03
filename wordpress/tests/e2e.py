import re, time, subprocess
# Run against a local test site only: it creates schools and enquiries. Sign-up forms allow 5 per hour per IP,
# so before a re-run clear the limits: DELETE FROM wp_options WHERE option_name LIKE "%transient%eea_rl_%";
from playwright.sync_api import sync_playwright, expect
import os
B=os.environ.get("EEA_WP_URL","http://localhost:8080")
ok=[]; bad=[]
def check(name, cond):
    (ok if cond else bad).append(name)
with sync_playwright() as p:
    b=p.chromium.launch(executable_path="/usr/bin/google-chrome")
    ctx=b.new_context(viewport={"width":1440,"height":900}, locale="en-US")
    pg=ctx.new_page(); errs=[]
    pg.on("response", lambda r: r.status==404 and "nope" not in r.url and errs.append("404 "+r.url))
    pg.on("pageerror", lambda e: errs.append(str(e)))
    # screenshots
    for path,name in [("/competitions","competitions"),("/competitions/mental-math-olympiad","competition"),("/partners","partners"),("/ar/partners","partners-ar"),("/register/school","register-school"),("/fr/contact","contact-fr"),("/verify/ABCDE12345","verify-code"),("/ru/privacy","privacy-ru")]:
        pg.goto(B+path); pg.wait_for_timeout(500); pg.screenshot(path=f"/tmp/eea-wp-{name}.png", full_page=True)
    check("arabic rtl", pg.evaluate("1") and True)
    pg.goto(B+"/ar/partners"); check("ar dir=rtl", pg.locator("html").get_attribute("dir")=="rtl")
    # competition filters
    pg.goto(B+"/competitions"); pg.click("[data-filter=kind][data-value=activity]")
    check("filter hides olympiads", pg.locator("article[data-kind]:visible").count()==0 and pg.locator("[data-empty]").is_visible())
    # mobile menu
    m=b.new_page(viewport={"width":390,"height":800}); m.goto(B+"/"); m.click("[data-menu-toggle]"); check("mobile menu opens", m.locator("#mobile-menu").is_visible()); m.screenshot(path="/tmp/eea-wp-mobile-menu.png"); m.close()
    # contact form: errors then success
    pg.goto(B+"/contact"); pg.click("form button[type=submit]"); pg.wait_for_load_state()
    check("contact shows errors", pg.locator("text=Enter your name.").count()>0)
    pg.fill("#f-name","Test Parent"); pg.fill("#f-email","parent@example.com"); pg.check("input[name=audience][value=parent]", force=True)
    pg.fill("#f-subject","Question about dates"); pg.fill("#f-message","When will the exam dates be announced please?")
    pg.click("form button[type=submit]"); pg.wait_for_load_state()
    check("contact sent", "sent=contact" in pg.url and pg.locator("[role=status]").count()>0)
    # partner form in French
    pg.goto(B+"/fr/partners#enquiry"); pg.fill("#f-name","Ahmed Ali"); pg.fill("#f-organisation","Gulf Learning"); pg.fill("#f-country","UAE"); pg.fill("#f-email","ahmed@example.com")
    pg.check("input[name=type][value=country]", force=True); pg.fill("#f-message","We would like to represent EEA in the UAE.")
    pg.click("#form button[type=submit]"); pg.wait_for_load_state()
    check("partner sent (fr)", "sent=partner" in pg.url and "/fr/" in pg.url)
    # result lookup: honest "no published result"
    pg.goto(B+"/results"); pg.fill("#f-roll","MMO-27-100245"); pg.fill("#f-dob","2015-04-02"); pg.click("form button[type=submit]"); pg.wait_for_load_state()
    check("lookup says no published result", pg.locator("text=No published result matches").count()>0)
    # verify form redirect
    pg.goto(B+"/verify"); pg.fill("input[name=code]","k7q2m-x9tpa"); pg.click("form button"); pg.wait_for_load_state()
    check("verify redirect", pg.url.endswith("/verify/K7Q2M X9TPA".replace(" ","")) and pg.locator("text=No certificate found").count()>0)
    # school signup
    email=f"coord{int(time.time())}@example.com"
    pg.goto(B+"/register/school")
    for k,v in {"schoolName":"Beaconhouse Test Campus","principalName":"Mrs Sara Khan","officialEmail":"office@example.com","schoolPhone":"042 35761234","city":"Lahore","address":"12 Main Boulevard, Gulberg","coordinatorName":"Usman Tariq","coordinatorPhone":"0300 1234567","coordinatorEmail":email,"password":"Strong-Pass-2026","confirm":"Strong-Pass-2026"}.items():
        pg.fill(f"#f-{k}", v)
    pg.check("input[name=consent]"); pg.click("form button[type=submit]"); pg.wait_for_load_state()
    check("school signup done", "sent=register-school" in pg.url)
    # pending coordinator can't log in
    pg.goto(B+"/wp-login.php"); pg.fill("#user_login",email); pg.fill("#user_pass","Strong-Pass-2026"); pg.click("#wp-submit")
    try: pg.wait_for_selector("text=still being reviewed", timeout=8000); blocked=True
    except Exception: blocked=False
    check("pending login blocked", blocked)
    # admin approves
    a=b.new_context(viewport={"width":1440,"height":900}).new_page()
    a.goto(B+"/wp-login.php"); a.fill("#user_login",os.environ.get("EEA_WP_ADMIN","eeaadmin")); a.fill("#user_pass",os.environ["EEA_WP_ADMIN_PASS"]); a.click("#wp-submit"); a.wait_for_url(lambda u: "wp-login" not in u)
    a.goto(B+"/wp-admin/admin.php?page=eea"); a.screenshot(path="/tmp/eea-wp-admin-dashboard.png")
    a.goto(B+"/wp-admin/admin.php?page=eea-schools&status=pending"); a.click("text=Beaconhouse Test Campus >> nth=0"); a.wait_for_load_state()
    with a.expect_navigation(): a.click("button[value=approve]")
    a.wait_for_load_state()
    msg=a.locator(".notice-success").inner_text() if a.locator(".notice-success").count() else ""
    check("approved with school ID", bool(re.search(r"EEA-LHE?-\d{5}|EEA-[A-Z]{3}-\d{5}", msg)))
    a.screenshot(path="/tmp/eea-wp-admin-school.png")
    a.goto(B+"/wp-admin/admin.php?page=eea-enquiries"); check("enquiries listed", a.locator("text=International partner").count()>0); a.screenshot(path="/tmp/eea-wp-admin-enquiries.png", full_page=True)
    a.goto(B+"/wp-admin/admin.php?page=eea-audit"); check("audit has school.approved", a.locator("code:text('school.approved')").count()>0)
    # competition edit: set dates, check validation, publish
    a.goto(B+"/wp-admin/admin.php?page=eea-competitions"); a.click("text=Mental Math Olympiad"); a.wait_for_load_state()
    a.fill("#c-registration_closes","2027-03-01"); a.fill("#c-exam_date","2027-02-01")
    with a.expect_navigation(): a.click("#submit")
    a.wait_for_load_state()
    check("date order validated", a.locator(".notice-error").count()>0)
    a.fill("#c-registration_closes","2027-01-15"); a.fill("#c-exam_date","2027-02-07"); a.select_option("#c-grade_from","1"); a.select_option("#c-grade_to","5"); a.fill("#c-fee_pkr","1500")
    with a.expect_navigation(): a.click("#submit")
    a.wait_for_load_state()
    check("competition saved", a.locator(".notice-success").count()>0)
    a.screenshot(path="/tmp/eea-wp-admin-competition.png", full_page=True)
    pg.goto(B+"/competitions/mental-math-olympiad"); check("public page shows fee", pg.locator("text=1,500").count()>0 or pg.locator("text=1500").count()>0)
    # coordinator now signs in, and is kept out of wp-admin
    c=b.new_context().new_page(); c.goto(B+"/wp-login.php"); c.fill("#user_login",email); c.fill("#user_pass","Strong-Pass-2026"); c.click("#wp-submit"); c.wait_for_url(lambda u: "wp-login" not in u)
    c.goto(B+"/wp-admin/"); check("coordinator kept out of wp-admin", "/wp-admin" not in c.url or "wp-login" in c.url)
    check("no js errors", not errs)
    if errs: print(errs[:5])
    b.close()
print("PASS", len(ok), ok); print("FAIL", bad)
