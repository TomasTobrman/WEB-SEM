# WEB-SEM

Semestrální práce z KIV/WEB

---

## Theme

Hlídání domácích mazlíčků

---

## Project Structure

example structure

```
Project
|-- api/
|   |-- profile_photos/
|   |-- db_controller.php
|   `-- router.php
|-- public/
|   |-- images/
|   |-- style/
|   |   |-- global.css
|   |   `-- other.css
|   `-- pages/
|       |-- home.php
|       |-- login.php
|       |-- order.php
|       `-- register.php
`-- index.php
```

---

## Database Model

relations are yet not set in stone

```mermaid
erDiagram
	WebUserRole {
		int role_id
		string label
		string description
	}
	
	WebUser {
		string email_address
		string name
		string surname
		int phone_number
		int role_id
		image photo
	}
	
	Worker {
		string email_address
		time shift_start
		time shift_end
		currency pay
	}
	
	Pet {
		int pet_uid
		string email_address
		string name
		string animal_type
		date date_in
		date date_out
	}
	
	Service {
		int service_id
		string label
		string description
		currency price
		int capacity
		bool availability
	}
	
	Order {
		int pet_id
		int service_id
		date order_date
	}
	
	WebUser }|..|| WebUserRole : ""
	Worker  ||--|| WebUser     : ""
	WebUser ||..|{ Pet         : ""
	Pet     ||--|{ Order       : ""
	Service ||--|{ Order       : ""
```

---
