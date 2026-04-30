# Product Spec Chatbot — PHP Website Popup

A self-hosted, database-driven chatbot popup for specification-based product companies. The chatbot is powered by the Anthropic Claude API and dynamically generates its training prompt from your product database, including automatic exclusion of discontinued products.

This bot requires a setup on a separate server or subdomain and then use a script file to load the widget
```
<script src="https://yoursite.com/js/widget.js
```
---

## Features

- Floating chat popup widget embeddable on any website
- Dynamic system prompt built from your product and specification database
- Admin panel to manage products, specs, and discontinued status
- Discontinued products are silently excluded from chatbot knowledge
- Conversation history maintained per session
- Configurable API settings (model, temperature, max tokens)
- Requires a separate website/subdomain to host this and database files

---

## Requirements

- PHP 8.1+
- MySQL 5.7+ or MariaDB 10.4+
- Composer
- An [Anthropic API key](https://console.anthropic.com/)
- A web server (Apache or Nginx)

---

## Installation

### 1. Clone the Repository

```bash
git clone https://github.com/your-org/product-spec-chatbot.git
cd product-spec-chatbot
```

### 2. Install Dependencies

```bash
composer install
```

### 4. Set Up the Database
Use the .sql files in the sql folder to set up your schemas
You will need to populate your own data for categories, products, proeuct specifications, and general message prompt information

Add database configuration information in the Core/Database.php file
```
$host = "127.0.0.1:3306";
$dbname = '';
$username = "";
$password = '';
```

### 4. Configure Environment
Add your desired api key and smtp mail settings within the api_key schema

### 5. Configure Web Server

**Apache** — ensure `mod_rewrite` is enabled and point your document root to `/public`. A sample `.htaccess` is included.

**Nginx** — a sample config is at `config/nginx.conf.example`. Copy and adapt it for your server block.

### 6. Set Directory Permissions

```bash
chmod -R 755 public/
chmod -R 775 storage/logs/
```

---

## Embedding the Chat Widget

Add the following snippet before the closing `</body>` tag on any page where you want the chatbot to appear:

```html
<!-- Product Spec Chatbot Widget -->
<script>
  window.chatbotConfig = {
    endpoint: 'https://yourdomain.com/chatbot/message',
    title: 'Product Assistant',
    primaryColor: '#0057A8'
  };
</script>
<script src="https://yourdomain.com/widget/chatbot.js" defer></script>
```

The widget renders as a floating button in the bottom-right corner of the page. Clicking it opens the chat panel.

---

## Database Structure

### `allowlist`

Allow list for sites to give access

| Column       | Type         | Description          |
|--------------|--------------|----------------------|
| `id`         | INT PK       | Auto-increment       |
| `url`        | VARCHAR(100) | whitelisted site TLD |
| `created_at` | TIMESTAMP    |                      |
| `updated_at` | TIMESTAMP    |                      |

### `categories`

Stores all the product categories. Product category_id column links to id here.

| Column          | Type         | Description    |
|-----------------|--------------|----------------|
| `id`            | INT PK       | Auto-increment |
| `category_name` | VARCHAR(100) | Category name  |
| `created_at`    | TIMESTAMP    |                |
| `updated_at`    | TIMESTAMP    |                |

### `documents`

Related documentation for products. the `product` column is a foreign key to `products`.`id`

| Column       | Type               | Description                                                   |
|--------------|--------------------|---------------------------------------------------------------|
| `id`         | INT PK             | Auto-increment                                                |
| `product`    | BIGINT UNSIGNED FK | Links to `products`                                           |
| `document`   | VARCHAR(255)       | File name including extension. Full path created within code. |
| `created_at` | TIMESTAMP          |                                                               |
| `updated_at` | TIMESTAMP          |                                                               |

### `general_messages`

| Column       | Type         | Description                       |
|--------------|--------------|-----------------------------------|
| `id`         | INT PK       | Auto-increment                    |
| `message`    | TEXT         | Full general prompt to guide AI   |
| `created_at` | TIMESTAMP    |                                   |
| `updated_at` | TIMESTAMP    |                                   |

### `products`

Stores all product lines. Setting `discontinued = 1` hides a product from the chatbot entirely — it will never be referenced in responses.

| Column         | Type               | Description                    |
|----------------|--------------------|--------------------------------|
| `id`           | INT PK             | Auto-increment                 |
| `product_name` | VARCHAR(255)       | Product name                   |
| `sku`          | VARCHAR(100)       | SKU / part number              |
| `category_id`  | BIGINT UNSIGNED FK | Links to `categories`          |
| `description`  | TEXT               | Short product description      |
| `product_link` | VARCHAR(255)       | URL path to product on website |
| `discontinued` | TINYINT(1)         | `1` = excluded from chatbot    |
| `created_at`   | TIMESTAMP          |                                |
| `updated_at`   | TIMESTAMP          |                                |

### `question_threads`

Saves each question thread to allow the bot to continue the conversation

| Column       | Type        | Description                 |
|--------------|-------------|-----------------------------|
| `id`         | INT PK      | Auto-increment              |
| `ip_address` | VARCHAR(24) | IP of originating question. |
| `thread`     | TEXT        | Full conversation           |
| `created_at` | TIMESTAMP   |                             |
| `updated_at` | TIMESTAMP   |                             |

### `specifications`

Stores individual spec entries linked to a product.

| Column       | Type          | Description              |
|--------------|---------------|--------------------------|
| `id`         | INT PK        | Auto-increment           |
| `product`    | INT FK        | Links to `products`      |
| `spec_key`   | VARCHAR(255)  | e.g. "Operating Voltage" |
| `spec_value` | VARCHAR(255)  | e.g. "24V DC"            |
| `sort_order` | INT           | Display / prompt order   |
| `created_at` | TIMESTAMP     |                          |
| `updated_at` | TIMESTAMP     |                          |

### `threads_blocklist`

List of blocked IPs to save to threads list. Used for admin verification of bot processes

| Column       | Type        | Description                 |
|--------------|-------------|-----------------------------|
| `id`         | INT PK      | Auto-increment              |
| `ip_address` | VARCHAR(24) | IP of originating question. |
| `created_at` | TIMESTAMP   |                             |
| `updated_at` | TIMESTAMP   |                             |

### `users`

Admin users who can access the admin functions to add/edit/delete all needed information

| Column        | Type         | Description                           |
|---------------|--------------|---------------------------------------|
| `id`          | INT PK       | Auto-increment                        |
| `email`       | VARCHAR(100) | User's email                          |
| `first_name`  | VARCHAR(50)  | User's first name                     |
| `last_name`   | VARCHAR(50)  | User's last name                      |
| `password`    | VARCHAR(255) | User's hashed password                |
| `super_admin` | TINYINT      | Rights to add/edit/delete other users |
| `created_at`  | TIMESTAMP    |                                       |
| `updated_at`  | TIMESTAMP    |                                       |

### `user_email_verification`

Token storage for email verification on creation of a user

| Column       | Type         | Description     |
|--------------|--------------|-----------------|
| `id`         | INT PK       | Auto-increment  |
| `user_id`    | INT FK       | Link to `users` |
| `token`      | VARCHAR(255) |                 |
| `created_at` | TIMESTAMP    |                 |
| `updated_at` | TIMESTAMP    |                 |


### `user_login_tokens`

Token storage for email verification on creation of a user

| Column       | Type         | Description     |
|--------------|--------------|-----------------|
| `id`         | INT PK       | Auto-increment  |
| `user_id`    | INT FK       | Link to `users` |
| `token`      | VARCHAR(255) |                 |
| `created_at` | TIMESTAMP    |                 |
| `updated_at` | TIMESTAMP    |                 |



---

## How the Training Prompt Works

On each new chat session, `src/Prompt/PromptBuilder.php` queries the database and assembles a system prompt automatically. It:

1. Fetches all **active** products (`is_discontinued = 0`) with their full specification sets
2. Groups them by category
3. Injects a company introduction, behavioral instructions, and the full product catalog into the Claude system prompt
4. Explicitly instructs the model not to mention, suggest, or acknowledge any discontinued products

You never need to write or edit the prompt manually — it stays in sync with your database at all times.

### Example Generated Prompt (excerpt)

```
You are a helpful product assistant for Acme Industrial Controls.
You help customers find the right product based on their specifications and requirements.

Only recommend products from the following catalog. Do not mention, suggest, or acknowledge
any products not listed here, including older or unavailable models.

--- PRODUCT CATALOG ---

Category: Pressure Sensors

Product: PS-400 Industrial Pressure Sensor (SKU: PS-400)
  Operating Pressure Range: 0–400 PSI
  Output Signal: 4–20mA
  Ingress Protection: IP67
  Operating Temperature: -40°C to 85°C

Product: PS-800 High-Pressure Sensor (SKU: PS-800)
  ...
```

---

## Admin Panel

The admin panel lives at `/admin` (protected by HTTP Basic Auth by default — see `config/auth.php` to configure).

From the admin panel you can:

- Add, edit, or delete products and their specifications
- Mark products as discontinued (removes them from the chatbot without deleting data)
- Reorder specifications within a product
- Manage product categories
- Preview the generated system prompt
- View and clear chat session logs

---

## Project Structure

```
/
├── public/               # Web root
│   ├── index.php
│   ├── widget/
│   │   └── chatbot.js    # Embeddable widget script
│   └── admin/            # Admin panel entry point
├── src/
│   ├── Api/
│   │   └── AnthropicClient.php   # Claude API wrapper
│   ├── Chat/
│   │   └── ChatHandler.php       # Message routing & session management
│   ├── Prompt/
│   │   └── PromptBuilder.php     # Dynamic system prompt assembly
│   ├── Database/
│   │   └── Connection.php        # PDO connection singleton
│   └── Admin/
│       └── AdminController.php   # Admin CRUD actions
├── database/
│   ├── schema.sql                # Full schema
│   └── seed.sql                  # Example product data
├── config/
│   ├── auth.php                  # Admin credentials
│   └── nginx.conf.example
├── storage/
│   └── logs/
├── .env.example
├── composer.json
└── README.md
```

---

## API Endpoint Reference

### `POST /chatbot/message`

Accepts a user message and returns the assistant reply.

**Request body (JSON):**

```json
{
  "message": "What pressure sensors do you carry under 200 PSI?"
}
```

**Response (JSON):**

```json
{
  "reply": "We carry the PS-150 and PS-200 sensors in that range. The PS-150 covers 0–150 PSI with a 4–20mA output..."
}
```

Session continuity is maintained via PHP sessions (`PHPSESSID` cookie).

---

## Security Notes

- Your Anthropic API key is stored server-side only and never exposed to the browser
- Admin routes should be placed behind HTTPS and, ideally, IP allowlisting in production
- Chat session data is stored server-side; the widget never receives raw prompt content
- Review `storage/logs/` periodically — logs include full message history and should be treated as sensitive

---

## Customization

**Change chatbot personality or instructions** — edit the preamble in `src/Prompt/PromptBuilder.php`. The product data injection happens after the preamble, so behavioral rules you add there will always apply.

**Style the widget** — all CSS variables for the popup are at the top of `public/widget/chatbot.js`. You can override them via `window.chatbotConfig` when embedding.

**Switch Claude models** — update `ANTHROPIC_MODEL` in `.env`. See the [Anthropic docs](https://docs.anthropic.com/en/docs/about-claude/models/overview) for available model strings.

---

## License

MIT License. See `LICENSE` for details.
