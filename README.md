# The Band Lab platform

Laravel 13 rebuild of The Band Lab website, expanded to support four connected units:

- TBL: The Band Lab
- TSL: The Strings Lab
- TVL: The Voice Lab
- TEL: The Event Lab

The public site uses Blade, Livewire 4, GSAP, and Three.js. Filament 5 provides the `/admin` content and submission workspace. Spatie Permission controls staff access and Activitylog records model changes.

## Local setup

Requirements: PHP 8.3 with `intl`, Composer, Node.js, and pnpm.

```bash
composer install
pnpm install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
pnpm run build
php artisan serve
```

Set `ADMIN_EMAIL` to an `@thebandlab.com` address and set a strong `ADMIN_PASSWORD` before seeding a non-local environment. The local seed falls back to `admin@thebandlab.com` and `password`; never use that password fallback in production.

The `/admin` workspace is limited to active, role-authorized `@thebandlab.com` accounts. On first sign-in, each administrator must scan the setup QR code with Google Authenticator (or another compatible authenticator app) and save the displayed recovery codes. Later sign-ins require both the account password and a current authenticator code. Authenticator settings and recovery codes can be managed from `/admin/profile`.

### Google Workspace sign-in

The admin login includes a **Continue with Google** popup. It accepts only verified identities whose trusted Google hosted-domain claim is `thebandlab.com`. A Workspace user signing in for the first time is provisioned locally with the `content_admin` role by default, then sent through the required Google Authenticator setup. Existing local users are linked by their verified email without replacing their assigned roles.

Create a Google OAuth 2.0 **Web application** client and register this authorized redirect URI (replace the origin with the deployed site URL):

```text
https://thebandlab.com/admin/auth/google/callback
```

Then configure:

```dotenv
GOOGLE_CLIENT_ID=your-client-id.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=your-client-secret
GOOGLE_REDIRECT_URI=/admin/auth/google/callback
GOOGLE_DEFAULT_ADMIN_ROLE=content_admin
```

## Frontend format switch

Set `FRONTEND_FORMAT` in `.env`, then rebuild or reload the application:

- `1`: harmonic currents
- `2`: instrument sculpture
- `3`: stage atmosphere

Invalid values fall back to format 1 and write a warning to the application log. All formats keep the same HTML, content, forms, routes, and admin system.

## Content and forms

Seed data includes clearly labelled placeholder events, partner marks, and stock image URLs. Replace these in Filament before launch. Public form records are persisted before mail notifications are queued. Configure the queue worker and production mail transport for deployment.

Legacy URLs preserved by the rebuild include `/our-story`, `/our-services`, `/events`, `/our-milestones`, `/our-partners`, `/contact`, `/join-us`, `/join-our-band`, `/donate`, `/donation-form`, and `/in-kind-donation`.

## Google Workspace mail

Enable 2-Step Verification and create an app password for the Workspace mailbox if your organisation allows app passwords. Use the authenticated mailbox as the sender. If `contact@thebandlab.com` is an alias or group, enter the actual mailbox and its app password as the SMTP credentials and use an authorised sender address. [Google app password instructions](https://support.google.com/accounts/answer/185833)

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtps
MAIL_HOST=smtp.gmail.com
MAIL_PORT=465
MAIL_USERNAME=contact@thebandlab.com
MAIL_PASSWORD="your-google-app-password"
MAIL_FROM_ADDRESS=contact@thebandlab.com
MAIL_FROM_NAME="The Band Lab"
CONTACT_NOTIFICATION_EMAIL=contact@thebandlab.com
```

Remove any existing `MAIL_URL` override. Run `php artisan migrate` to apply the contact form schema update, then `php artisan config:cache` and `php artisan queue:restart`. Run a supervised `php artisan queue:work` process if the queue connection is asynchronous. Submit one contact form using an inbox you control and verify the enquiry notification at `contact@thebandlab.com` and the acknowledgement at the test inbox.

If app passwords are unavailable, ask the Workspace admin to configure Google’s SMTP relay for the deployment. [Google Workspace SMTP relay](https://knowledge.workspace.google.com/admin/gmail/advanced/route-outgoing-smtp-relay-messages-through-google)

## Legacy content import

Import a normalized JSON export with optional `pages`, `events`, `services`, `milestones`, `partners`, and `redirects` arrays:

```bash
php artisan tbl:import-legacy storage/app/imports/thebandlab.json --dry-run
php artisan tbl:import-legacy storage/app/imports/thebandlab.json
```

Run the dry pass first. Records are matched by slug, title, or source path and updated safely inside a database transaction.

## Verification

```bash
php artisan test
pnpm run build
php artisan view:cache
php artisan route:list
```
