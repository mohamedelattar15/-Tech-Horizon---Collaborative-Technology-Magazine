# 🛠️ How Tech Horizon Works

This guide explains the underlying workflows, user roles, and the article lifecycle within the **Tech Horizon** platform.

---

## 🔄 The Article Lifecycle

The core of Tech Horizon is a multi-stage validation process that ensures high-quality content.

```mermaid
graph TD
    A[Member Writes Article] --> B(Submission)
    B --> C{Theme Manager Review}
    C -- Rejected --> D[Author Notified / Edit Mode]
    C -- Accepted --> E[Visible to Theme Subscribers]
    E --> F[Theme Manager Proposes to Editor]
    F --> G{Editor Final Review}
    G -- Rejected --> E
    G -- Validated --> H[Assigned to Magazine Issue]
    H --> I[Published in 'Numéro' - Publicly Visible]
```

1.  **Submission**: Any registered member can submit an article related to a specific theme.
2.  **Theme Review**: The Theme Manager (expert in that field) reviews the content. If accepted, it becomes available to the theme's subscribers.
3.  **Promotion**: If the article is exceptional, the Theme Manager proposes it to the Chief Editor.
4.  **Final Validation**: The Editor reviews the proposal.
5.  **Publication**: The Editor assigns the article to a specific "Numéro" (Issue) and publishes it for the general public.

---

## 👥 Role Permissions Breakdown

The platform uses a strict **Role-Based Access Control (RBAC)** system.

| Feature | Visitor | Member | Theme Manager | Editor |
| :--- | :---: | :---: | :---: | :---: |
| View Published Issues | ✅ | ✅ | ✅ | ✅ |
| Subscribe to Themes | ❌ | ✅ | ✅ | ✅ |
| Submit Articles | ❌ | ✅ | ✅ | ✅ |
| Rate & Comment | ❌ | ✅ | ✅ | ✅ |
| Manage Theme Submissions | ❌ | ❌ | ✅ | ✅ |
| Propose Articles for Issues | ❌ | ❌ | ✅ | ✅ |
| Moderate Discussions | ❌ | ❌ | ✅ | ✅ |
| Create/Publish Issues | ❌ | ❌ | ❌ | ✅ |
| Manage Users & Roles | ❌ | ❌ | ❌ | ✅ |

---

## 🗄️ Database Architecture (Key Entities)

- **Users**: Central identity table with role attributes (`member`, `theme_manager`, `editor`).
- **Themes**: Logical groupings of content (e.g., AI, IoT). Each theme has a designated `manager_id`.
- **Articles**: The main content unit. Tracks status (`pending`, `accepted`, `rejected`, `proposed`, `published`) and relations to `Themes` and `Numeros`.
- **Numeros (Issues)**: Collections of published articles, released periodically.
- **Abonnements (Subscriptions)**: A many-to-many link between `Users` and `Themes`.
- **Ratings & Notes**: User interactions with articles.
- **Conversations**: Stores discussion history for specific articles.

---

## 🔒 Security & Backend

- **Authentication**: Custom authentication logic managing login, registration, and account approval status.
- **Middlewares**: Every sensitive route is protected by `auth` and custom role-verification middleware to prevent unauthorized access.
- **Validation**: All user inputs (submissions, ratings, comments) are validated through Laravel's FormRequests to prevent XSS and SQL Injection.

---

*For technical support or deployment questions, please contact the development team.*
