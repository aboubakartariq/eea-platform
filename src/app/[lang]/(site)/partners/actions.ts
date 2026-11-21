"use server";

import { z } from "zod";
import { localizeState } from "@/i18n/server";
import { keepValues, type FormValues } from "@/lib/form-values";
import { db, schema } from "@/db";
import { audit } from "@/lib/server/audit";
import { rateLimit } from "@/lib/server/rate-limit";
import { requestInfo } from "@/lib/server/request";

export type PartnerState = { values?: FormValues; ok?: boolean; error?: string; fieldErrors?: Record<string, string> } | undefined;

const PARTNER_TYPES = ["country", "schools", "organisations", "sponsors", "other"] as const;
const TYPE_NAMES: Record<(typeof PARTNER_TYPES)[number], string> = {
  country: "Country representative",
  schools: "Schools abroad",
  organisations: "Education organisation",
  sponsors: "Sponsorship",
  other: "Other",
};

const partnerSchema = z.object({
  name: z.string().trim().min(2, "Enter your name.").max(120),
  organisation: z.string().trim().min(2, "Enter your organisation's name.").max(160),
  country: z.string().trim().min(2, "Enter your country.").max(80),
  type: z.enum(PARTNER_TYPES, { message: "Choose a type of partnership." }),
  email: z.string().trim().toLowerCase().email("Enter a valid email address.").max(254),
  phone: z.string().trim().max(32).regex(/^[+0-9 ()-]*$/, "Enter a valid phone number.").optional().or(z.literal("")),
  website: z
    .string()
    .trim()
    .max(200)
    .refine((v) => v === "" || /^(https?:\/\/)?[a-z0-9-]+(\.[a-z0-9-]+)+(\/\S*)?$/i.test(v), "Enter a valid website address.")
    .optional()
    .or(z.literal("")),
  message: z.string().trim().min(20, "Tell us a little more (at least 20 characters).").max(4000),
});

const FIELDS = ["name", "organisation", "country", "type", "email", "phone", "website", "message"];

async function run(_prev: PartnerState, formData: FormData): Promise<PartnerState> {
  // Honeypot: real visitors never fill this hidden field.
  if (String(formData.get("company_url") ?? "").length > 0) return { ok: true };

  const parsed = partnerSchema.safeParse(Object.fromEntries(FIELDS.map((k) => [k, formData.get(k) ?? ""])));
  if (!parsed.success) return { values: keepValues(formData), fieldErrors: Object.fromEntries(parsed.error.issues.map((i) => [String(i.path[0]), i.message])) };

  const { ip } = await requestInfo();
  if (!(await rateLimit(`partner:${ip ?? "unknown"}`, 5, 60 * 60))) {
    return { values: keepValues(formData), error: "You've sent several messages recently. Please try again in an hour." };
  }
  const d = parsed.data;
  // Partnership enquiries go to the same staff inbox as other enquiries, marked as "partner".
  const message = [
    `Organisation: ${d.organisation}`,
    `Country: ${d.country}`,
    `Interested in: ${TYPE_NAMES[d.type]}`,
    d.website ? `Website: ${d.website}` : null,
    `Language of the page: ${String(formData.get("locale") ?? "en")}`,
    "",
    d.message,
  ]
    .filter((x) => x !== null)
    .join("\n");
  const [row] = await db
    .insert(schema.contactEnquiries)
    .values({
      name: d.name,
      email: d.email,
      phone: d.phone || null,
      audience: "partner",
      subject: `Partnership: ${TYPE_NAMES[d.type]} · ${d.country}`.slice(0, 160),
      message,
      ip,
    })
    .returning({ id: schema.contactEnquiries.id });
  await audit({ action: "enquiry.received", entityType: "enquiry", entityId: row.id, after: { kind: "partnership", type: d.type, country: d.country } });
  return { ok: true };
}

export async function submitPartnerAction(prev: PartnerState, formData: FormData): Promise<PartnerState> {
  return localizeState(await run(prev, formData), formData);
}
