# KIV/WEB

Semestrální práce z KIV/WEB

_vše v tomto dokumentu se může změnit v průběhu vývoje_

## Téma

Hlídání domácích mazlíčků

## Struktura Projektu

```
.
|-- controller/
|   |-- home.php
|   |-- login.php
|   `-- ...
|-- model/
|   |-- auth.php
|   |-- home.php
|   |-- login.php
|   `-- ...
|-- public/
|   |-- image/
|   `-- style/
|       |-- global.css
|       `-- ...
|-- view/
|   |-- _template.html
|   |-- error.html
|   |-- home.html
|   |-- login.html
|   |-- order.html
|   `-- ...
`-- index.php
```

## Diagram Databáze

```mermaid
erDiagram
	WebUserRole {
		INTEGER role_id PK
		VARCHAR label
		VARCHAR description
	}
	
	WebUser {
		VARCHAR email_address PK
		VARCHAR name
		VARCHAR surname
		INTEGER phone_number
		INTEGER role_id       FK
		VARCHAR photo_path
	}
	
	Worker {
		VARCHAR email_address PK,FK
		TIME shift_start
		TIME shift_end
		DECIMAL pay
	}
	
	Pet {
		INTEGER pet_uid PK
		VARCHAR user_email_address FK
		VARCHAR worker_email_address FK
		VARCHAR name                 
		VARCHAR animal_type          
		DATETIME date_in              
		DATETIME date_out             
	}
	
	Service {
		INTEGER service_id PK
		VARCHAR label
		VARCHAR description
		DECIMAL price
		INTEGER capacity
		TINYINT availability
	}
	
	Order {
		INTEGER pet_id PK,FK
		INTEGER service_id PK,FK
		DATETIME order_time PK
	}
	
	WebUserRole ||..|{ WebUser : ""
	Worker      ||--|| WebUser : ""
	Worker      ||..|{ Pet     : ""
	WebUser     ||..|{ Pet     : ""
	Pet         ||--|{ Order   : ""
	Service     ||--|{ Order   : ""
```

## WebUserRole

1. SuperAdmin
	- veškerá správa a kontrola
2. Admin
	- správa webu
	- správa všech uživatelů kromě dalších Adminů a SuperAdmina
	- správa rolí kromě Admin a SuperAdmin
	- úprava obsahu
3. Vedoucí
	- vše Pracovníka
	- viditelný status všech mazlíčků
	- správa Pracovníků (směny, plat, přiřazení mazlíčci, atp)
4. Pracovník
	- vše Zákazníka
	- docházkový systém
	- viditelný status přirazených mazlíčků
5. Uživatel
	- objednání hlídání
	- objednání služeb
	- viditelný status svých mazlíčků

#### Poznámky:

Admin nemá možnost upravovat specifické vlastnosti pracovníků (plat, směny, přiřazení mazlíčci, atp). Toto je práce vedoucích. SuperAdmin však k těmto informacím přístup má a může je upravovat.

Je zamýšleno, že SuperAdminem je majitel, který spravuje veškeré funkce svého podniku. Adminy pak představují uživatelé, jejichž náplní práce je správa Webu.

SuperAdmin se nenazývá Majitel, jelikož majitel může najmout na tuto pozici někoho jiného.

SuperAdmin by měl správně existovat právě jeden, ale v případě více majitelů, či v případě navíc najatého SuperAdmina, se může stát, že bude zapotřebí uživatelů s touto rolí více.
