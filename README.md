# WEB-SEM

Semestrální práce z KIV/WEB

---

## Theme

Hlídání domácích mazlíčků

---

## Database Model (WIP)

```mermaid
erDiagram

WebUser {
	string email_address PK
	int role_id FK
	int phone_number
	string username
}

WebUserRole {
	int role_id
	string label
	string description
}

Client {
	string email_address
	string name
	string surname
}

Pet {
	int pet_id PK
	string email_address FK
	string name
	string animal_type
}

Service {
	int service_id PK
	string label
	string description
	int capacity
	float price
}

Order {
	int pet_id
	int service_id
}

WebUser }|..|| WebUserRole : ""
Client  ||--|| WebUser     : ""
Client  ||..|{ Pet         : ""
Pet     ||--o{ Order       : ""
Service ||--o{ Order       : ""

```

---
