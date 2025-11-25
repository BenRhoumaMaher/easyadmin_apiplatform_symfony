# Symfony Integration: EasyAdmin, API Platform & JWT Security

## 🚀 Features

* **Admin Dashboard:** Full CRUD operations using **EasyAdmin 3**.
* **API Documentation:** Auto-generated Swagger/OpenAPI documentation via **API Platform**.
* **Smart Image Uploads:** Integrated **VichUploaderBundle** with a split-field strategy (Preview vs. Upload) and unique file naming.
* **Hybrid Security System:**
    * **JWT Authentication:** Secure token-based access for the API (`lexik/jwt-authentication-bundle`).
* **User Management:**
    * Login / Logout / Remember Me functionality.
    * Role-Based Access Control (RBAC) for Admin vs. Users.
* **Event Listeners:** Automated "Publisher Mapping" using `EventSubscriberInterface` to assign the current user to entities upon creation.
* **Translation:** Multi-language support configuration.

## 🛠️ Tech Stack

* **Framework:** Symfony 5.1
* **ORM:** Doctrine ORM (Configured for legacy DBAL compatibility)
* **API:** API Platform Core
* **Admin:** EasyAdmin 3
* **Uploads:** VichUploaderBundle
* **Security:** LexikJWTAuthenticationBundle

## ⚙️ Installation

### 1. Clone the Repository
```bash
git clone [https://github.com/BenRhoumaMaher/easyadmin_apiplatform_symfony.git](https://github.com/BenRhoumaMaher/easyadmin_apiplatform_symfony.git)
cd easyadmin_apiplatform_symfony
