"use client";

import { useActionState } from "react";
import { CheckCircle2 } from "lucide-react";
import { val } from "@/lib/form-values";
import { submitPartnerAction } from "./actions";
import { Field, FormMessage, SubmitButton, TextArea } from "@/components/ui/form";
import { LocaleField, useI18n } from "@/i18n/client";

const TYPES = ["country", "schools", "organisations", "sponsors", "other"] as const;

export function PartnerForm() {
  const { t, href } = useI18n();
  const f = t.partners.form;
  const [state, action] = useActionState(submitPartnerAction, undefined);
  if (state?.ok) {
    return (
      <div className="rounded-[var(--radius-card)] bg-emerald-50 p-8 text-center ring-1 ring-emerald-200" role="status">
        <CheckCircle2 className="mx-auto size-10 text-emerald-600" aria-hidden />
        <h3 className="mt-3 text-xl font-bold">{f.sentTitle}</h3>
        <p className="mt-2 text-muted">{f.sent}</p>
      </div>
    );
  }
  const e = state?.fieldErrors;
  return (
    <form action={action} className="space-y-5" noValidate>
      <LocaleField />
      <FormMessage error={state?.error} />
      <div className="grid gap-5 sm:grid-cols-2">
        <Field label={f.name} name="name" defaultValue={val(state?.values, "name")} autoComplete="name" required maxLength={120} error={e?.name} />
        <Field label={f.organisation} name="organisation" defaultValue={val(state?.values, "organisation")} autoComplete="organization" required maxLength={160} error={e?.organisation} />
        <Field label={f.country} name="country" defaultValue={val(state?.values, "country")} autoComplete="country-name" required maxLength={80} error={e?.country} />
        <Field label={f.email} name="email" defaultValue={val(state?.values, "email")} type="email" autoComplete="email" required error={e?.email} />
        <Field label={f.phone} name="phone" defaultValue={val(state?.values, "phone")} type="tel" autoComplete="tel" maxLength={32} error={e?.phone} />
        <Field label={f.website} name="website" defaultValue={val(state?.values, "website")} type="url" autoComplete="url" maxLength={200} error={e?.website} />
      </div>
      <fieldset>
        <legend className="text-sm font-semibold text-navy-900">{f.type}</legend>
        <div className="mt-2 flex flex-wrap gap-2">
          {TYPES.map((k) => (
            <label key={k} className="cursor-pointer rounded-full px-4 py-2.5 text-sm ring-1 ring-line transition-colors has-[:checked]:bg-navy-600 has-[:checked]:text-white has-[:checked]:ring-navy-600 has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-gold">
              <input type="radio" name="type" value={k} defaultChecked={val(state?.values, "type") === k} className="sr-only" required />
              {f.types[k]}
            </label>
          ))}
        </div>
        {e?.type && <p className="mt-1.5 text-sm text-red-700">{e.type}</p>}
      </fieldset>
      <TextArea label={f.message} name="message" required maxLength={4000} error={e?.message} rows={6} defaultValue={val(state?.values, "message")} />
      <div aria-hidden className="absolute -start-[9999px]">
        <label>Company URL <input name="company_url" tabIndex={-1} autoComplete="off" /></label>
      </div>
      <p className="text-xs text-muted">{f.privacy} <a href={href("/privacy")} className="underline">{f.privacyLink}</a>.</p>
      <SubmitButton variant="gold" pendingText={f.sending} className="sm:w-auto">{f.send}</SubmitButton>
    </form>
  );
}
