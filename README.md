# KIV/WEB

Semestrální práce z KIV/WEB

_vše v tomto dokumentu se může změnit v průběhu vývoje_

## Téma

Hlídání domácích mazlíčků

## Struktura Projektu

```
.
|-- .git/
|-- app/
|   |-- controller/
|   |   |-- error.php
|   |   |-- home.php
|   |   |-- login.php
|   |   `-- ...
|   |-- model/
|   |   |-- auth.php
|   |   |-- db.php
|   |   `-- ...
|   `-- view/
|       |-- _templates/
|       |   |-- layout.twig
|       |   |-- navbar.twig
|       |   `-- ...
|       |-- error/index.twig
|       |-- home/index.twig
|       |-- login/index.twig
|       `-- ...
|-- public/
|   |-- css/
|   |   |-- global.css
|   |   `-- ...
|   |-- img/
|   |-- js/
|   |-- .htaccess
|   `-- index.php
|-- .gitignore
|-- .htaccess
|-- composer.json
|-- package.json
`-- README.md
```

## Diagram Databáze

```mermaid
erDiagram
	Role {
		INTEGER role_id PK
		VARCHAR label
		VARCHAR description
	}
	
	User {
	  INTEGER user_id
		VARCHAR email_address
		VARCHAR name
		VARCHAR surname
		INTEGER phone_number
		INTEGER role_id FK
		VARCHAR photo_path
	}
	
	Shift {
	  INTEGER shift_id PK
		VARCHAR email_address FK
		DATETIME shift_start
		DATETIME shift_end
	}
	
	Pet {
		INTEGER pet_id PK
		INTEGER user_id FK
		VARCHAR name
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
		INTEGER order_id PK
		INTEGER user_id FK
		INTEGER pet_id FK
		INTEGER service_id FK
		DATETIME order_time
	}
	
	Role    }|--|| User    : "belongs to"
	User    ||--|{ Shift   : "works"
	User    }|--|| Pet     : "owns"
	User    ||--|{ Order   : "works on"
	Pet     ||--|{ Order   : "gets"
	Order   }|--|| Service : "provides"
```

## Role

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
