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

The `/admin` workspace is limited to active, role-authorized `@thebandlab.com` accounts. `ADMIN_BACKDOOR=true` enables the admin area. Configure the login methods separately with these settings.

| Setting | Effect |
| --- | --- |
| `SIGN_IN=true` | Enable Google Workspace sign-in with the OAuth credentials below. |
| `PASSWORD_LOGIN=true` | Allow account email and password sign-in. Set to `false` for Google only after verifying OAuth works. |
| `2FA=false` | Make website authenticator enrollment optional. Set to `true` to require enrollment before entering the dashboard or Content Workspace. An omitted setting defaults to required. |

After changing the production environment, run `php artisan config:cache` followed by `php artisan route:cache`. Keep at least one working sign-in method enabled. Disabling passwords without a configured Google client leaves sign-in unavailable.

Users who enrolled in the website authenticator still need a code or recovery code on account password sign-in. Manage these in `/admin/profile`. Google sign-in uses Google's verification flow. The website setting does not change Workspace verification policies.

For compatibility, installations with both `SIGN_IN=false` and `2FA=false` and no `PASSWORD_LOGIN` setting retain the legacy single-password login using `ADMIN_EMAIL` and `ADMIN_PASSWORD`. Set `PASSWORD_LOGIN=true` explicitly to use individual accounts instead.

### Google Workspace sign-in

The **Continue with Google** popup accepts only verified identities whose trusted Google hosted-domain claim is `thebandlab.com`. A Workspace user signing in for the first time is provisioned locally with the `content_admin` role by default. Existing local users are linked by their verified email without replacing their assigned roles.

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

Manage concert and gallery content through Editorial Items and upload public images through Site Images in Filament. Contact, booking, festival and gift enquiries are saved before sending mail during the request. Applications and in-kind donation offers queue separate team and visitor emails. Gala Planner requests send the visitor one email with the PDF during the request and queue a team alert. Newsletter signup queues a welcome email only for new or reactivated subscriptions.

Visitor confirmations go to the email address supplied on the form. Replies go to `CONTACT_NOTIFICATION_EMAIL`. WhatsApp-only enquiries have no visitor email. Gift emails acknowledge the submitted details or invoice request. The website does not verify bank or DuitNow payments.

The About page links to `/our-partners`, and Support Us links to `/in-kind-donation`.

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
ADMIN_NOTIFICATION_EMAIL=admin@thebandlab.com
```

Remove any existing `MAIL_URL` override. Run `php artisan migrate` to apply the contact form schema update, then `php artisan config:cache` and `php artisan queue:restart`. Run a supervised `php artisan queue:work` process if the queue connection is asynchronous. Submit one contact form using an inbox you control and verify the enquiry notification at `CONTACT_NOTIFICATION_EMAIL` and the acknowledgement at the test inbox.

If app passwords are unavailable, ask the Workspace admin to configure Google’s SMTP relay for the deployment. [Google Workspace SMTP relay](https://knowledge.workspace.google.com/admin/gmail/advanced/route-outgoing-smtp-relay-messages-through-google)

## Submission email status

Deploy the `submission_emails` migration with `php artisan migrate --force` before serving the updated code. Restart queue workers with `php artisan queue:restart`. The team recipient is `CONTACT_NOTIFICATION_EMAIL` for enquiries, applications and planner requests. In-kind donations use `ADMIN_NOTIFICATION_EMAIL`. Newsletter signup sends only the visitor email.

In `/admin/contact-submissions`, `/admin/applications`, `/admin/in-kind-donations` and `/admin/newsletter-subscribers`, check **Email Status** for the applicable team and visitor badges. Use **View** to see the address, last update, message ID or failure reason, and whether Laravel saved a fallback. Refresh the list after the queue runs.

| Badge | Meaning |
| --- | --- |
| Sent | The sending transport accepted the message. Use the message ID in your provider's logs to check final delivery. |
| Queued | Processing is pending, including queue retries. Check the worker if this persists. |
| Failed | Sending failed. SMTP failures fall back to the mail log after any queue retries. A logged copy still requires manual follow-up. |
| Logged only | `MAIL_MAILER=log` wrote the message to the log without sending. |
| Simulated | The in-memory array transport handled the message during testing. |
| Not tracked | No email record exists, including for submissions made before this migration. |

Search `storage/logs/laravel.log` for `Submission email` and match the form, submission ID and recipient. Status entries omit the message body. Keep logs private because they include recipient addresses and the log transport writes full fallback messages. `MAIL_LOG_CHANNEL` can override the destination for those copies.

## Verification

```bash
php artisan test
pnpm run build
php artisan view:cache
php artisan route:list
```
