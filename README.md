# Tuottajamarket

**Tuottajamarket** is a web-based marketplace for locally produced food.
The project allows users to register, log in, browse products, filter products by category, add products to a shopping cart and place orders.

---

# 🇫🇮 Suomi

## Projektin kuvaus

**Tuottajamarket** on verkkokauppasovellus, jonka tarkoituksena on tarjota asiakkaille helppo tapa ostaa paikallisesti tuotettuja lähiruokatuotteita.

Sovelluksessa käyttäjä voi:

* rekisteröityä
* kirjautua sisään
* selata tuotteita
* hakea tuotteita nimellä
* suodattaa tuotteita kategorian mukaan
* lisätä tuotteita ostoskoriin
* muuttaa tuotteiden määriä
* poistaa tuotteita ostoskorista
* tarkistaa tilauksen
* tehdä tilauksen
* tarkastella tilauksen tietoja

Projektissa on myös responsiivinen käyttöliittymä, joka toimii tietokoneella ja mobiililaitteilla.

## Käytetyt teknologiat

* **PHP** — palvelinpuolen ohjelmointi
* **MySQL** — tietokanta
* **HTML5** — sivujen rakenne
* **CSS3** — ulkoasu ja responsiivisuus
* **JavaScript** — käyttöliittymän interaktiivisuus
* **Google Material Icons** — käyttöliittymän ikonit

## Projektin tärkeimmät sivut

### Etusivu

Etusivulla esitellään Tuottajamarket-palvelu.

Sivulla on:

* logo
* navigaatio
* hero-osio
* taustakuva
* palvelun esittely
* "Kuinka Se Toimii" -osio
* seitsemän vaihetta palvelun käyttämiseen
* footer

### Verkkokauppa

Verkkokaupassa käyttäjä voi:

* nähdä kaikki tuotteet
* hakea tuotteita
* suodattaa tuotteita kategorian perusteella
* nähdä tuotteen nimen
* nähdä tuotteen kategorian
* nähdä tuotteen kuvauksen
* nähdä hinnan
* lisätä tuotteen ostoskoriin

### Ostoskori

Ostoskorissa käyttäjä voi:

* nähdä valitut tuotteet
* lisätä tuotteen määrää
* vähentää tuotteen määrää
* poistaa tuotteen
* nähdä tuotteiden hinnat
* nähdä tilauksen kokonaishinnan

### Rekisteröityminen ja kirjautuminen

Ostoksen tekeminen vaatii käyttäjätilin.

Käyttäjä voi:

* luoda uuden käyttäjätilin
* kirjautua sisään
* käyttää omaa käyttäjätunnustaan
* kirjautua ulos

### Tilaukset

Kirjautunut käyttäjä voi tehdä tilauksen ostoskorin tuotteista.

Tilaukseen tallennetaan esimerkiksi:

* käyttäjän nimi
* sähköposti
* puhelinnumero
* tilauksen päivämäärä
* tilauksen tuotteet
* tuotteiden määrät
* tilauksen loppusumma

## Tietokanta

Projektissa käytetään MySQL-tietokantaa.

### Users

Käyttäjien tiedot:

```text
id
login
email
password
role
```

### Products

Tuotteiden tiedot sisältävät esimerkiksi:

```text
id
name
description
prize
category_id
```

### Cart

Ostoskorin tiedot:

```text
id
order_id
session
```

### Cart_item

Ostoskorin tuotteet:

```text
id
cart_id
product_id
amount
```

### Orders

Tilausten tiedot:

```text
id
session
name
email
phone
datetime
```

Tilauksen tuotteet haetaan ostoskorin ja tuotteiden tietojen avulla.

## Ostoskorin toiminta

Kun käyttäjä lisää tuotteen ostoskoriin, sovellus tarkistaa ensin käyttäjän session.

Session avulla löydetään käyttäjän ostoskori.

Jos tuotetta ei ole ostoskorissa, uusi `cart_item` luodaan.

Jos tuote on jo ostoskorissa, sen `amount`-arvoa kasvatetaan yhdellä.

## Responsiivisuus

Sivusto on suunniteltu toimimaan myös mobiililaitteilla.

Tietokoneella tuotteet näytetään kolmen sarakkeena.

Mobiililaitteella tuotteet näytetään yhden sarakkeena.

Myös navigaatio, hero-osio, ostoskori, tilauslomake ja footer mukautuvat pienemmälle näytölle.

## Käynnistäminen XAMPP:lla

1. Asenna XAMPP.
2. Käynnistä **Apache**.
3. Käynnistä **MySQL**.
4. Luo MySQL-tietokanta.
5. Tuo projektin tietokantataulut.
6. Kopioi projekti XAMPP:n `htdocs`-kansioon.

Esimerkiksi:

```text
C:\xampp\htdocs\verkkokauppa
```

7. Avaa selaimessa:

```text
http://localhost/verkkokauppa/
```

---

# 🇬🇧 English

## Project Description

**Tuottajamarket** is a web-based marketplace for locally produced food.

The purpose of the project is to provide customers with an easy way to browse and purchase locally produced food products.

Users can:

* register an account
* log in
* browse products
* search for products
* filter products by category
* add products to the shopping cart
* change product quantities
* remove products from the cart
* review their order
* place an order
* view order information

The website is responsive and works on both desktop and mobile devices.

## Technologies

* **PHP** — server-side programming
* **MySQL** — database
* **HTML5** — page structure
* **CSS3** — styling and responsive design
* **JavaScript** — interactive functionality
* **Google Material Icons** — interface icons

## Main Pages

### Homepage

The homepage introduces the Tuottajamarket service.

It contains:

* logo
* navigation
* hero section
* background image
* service introduction
* "How It Works" section
* seven steps explaining the service
* footer

### Online Shop

The shop allows users to:

* view available products
* search for products
* filter products by category
* view product names
* view product categories
* view descriptions
* view prices
* add products to the shopping cart

### Shopping Cart

The shopping cart allows users to:

* view selected products
* increase product quantity
* decrease product quantity
* remove products
* view product prices
* see the total order price

### Registration and Login

A user account is required to place an order.

Users can:

* create an account
* log in
* use their username
* log out

### Orders

Logged-in users can create an order from the products in their shopping cart.

Order information includes, for example:

* customer name
* email
* phone number
* order date and time
* ordered products
* product quantities
* total price

## Database

The project uses a MySQL database.

### Users

User information:

```text
id
login
email
password
role
```

### Products

Product information includes, for example:

```text
id
name
description
prize
category_id
```

### Cart

Shopping cart information:

```text
id
order_id
session
```

### Cart_item

Products inside the shopping cart:

```text
id
cart_id
product_id
amount
```

### Orders

Order information:

```text
id
session
name
email
phone
datetime
```

The products belonging to an order are retrieved using the cart and product data.

## Shopping Cart Logic

When a user adds a product to the cart, the application first checks the user's session.

The session is used to identify the user's shopping cart.

If the product does not exist in the cart, a new `cart_item` is created.

If the product already exists in the cart, its `amount` value is increased by one.

## Responsive Design

The website is designed to work on mobile devices as well as desktop computers.

On desktop screens, products are displayed in three columns.

On mobile screens, products are displayed in a single column.

The navigation, hero section, shopping cart, order form and footer are also adapted for smaller screens.

## Running the Project with XAMPP

1. Install XAMPP.
2. Start **Apache**.
3. Start **MySQL**.
4. Create the MySQL database.
5. Import the required database tables.
6. Copy the project into the XAMPP `htdocs` folder.

For example:

```text
C:\xampp\htdocs\verkkokauppa
```

7. Open the project in your browser:

```text
http://localhost/verkkokauppa/
```

---

# 🇷🇺 Русский

## Описание проекта

**Tuottajamarket** — это веб-магазин локально произведённых продуктов питания.

Цель проекта — предоставить пользователям простой способ находить и покупать продукты местных производителей.

Пользователь может:

* зарегистрироваться
* войти в аккаунт
* просматривать товары
* искать товары
* фильтровать товары по категориям
* добавлять товары в корзину
* изменять количество товаров
* удалять товары из корзины
* проверять содержимое заказа
* оформлять заказ
* просматривать информацию о заказе

Сайт адаптирован для компьютеров и мобильных устройств.

## Используемые технологии

* **PHP** — серверная часть приложения
* **MySQL** — база данных
* **HTML5** — структура страниц
* **CSS3** — стилизация и адаптивность
* **JavaScript** — интерактивные элементы
* **Google Material Icons** — иконки интерфейса

## Основные страницы

### Главная страница

Главная страница представляет сервис Tuottajamarket.

На ней находятся:

* логотип
* навигация
* hero-секция
* фоновое изображение
* описание сервиса
* раздел "Как это работает"
* семь этапов использования сервиса
* footer

### Магазин

В магазине пользователь может:

* просматривать товары
* искать товары
* фильтровать товары по категориям
* видеть название товара
* видеть категорию товара
* видеть описание
* видеть цену
* добавлять товары в корзину

### Корзина

В корзине пользователь может:

* просматривать выбранные товары
* увеличивать количество товара
* уменьшать количество товара
* удалять товар
* видеть стоимость товаров
* видеть общую стоимость заказа

### Регистрация и вход

Для оформления заказа пользователь должен иметь аккаунт.

Пользователь может:

* зарегистрировать аккаунт
* войти в систему
* использовать свой логин
* выйти из аккаунта

### Заказы

Авторизованный пользователь может оформить заказ на основе товаров, находящихся в корзине.

В заказе сохраняется, например:

* имя пользователя
* электронная почта
* номер телефона
* дата и время заказа
* товары заказа
* количество каждого товара
* общая стоимость

## База данных

Проект использует базу данных MySQL.

### Users

Данные пользователей:

```text
id
login
email
password
role
```

### Products

Данные товаров включают:

```text
id
name
description
prize
category_id
```

### Cart

Данные корзины:

```text
id
order_id
session
```

### Cart_item

Товары внутри корзины:

```text
id
cart_id
product_id
amount
```

### Orders

Данные заказов:

```text
id
session
name
email
phone
datetime
```

Товары, относящиеся к заказу, определяются через данные корзины и таблицы товаров.

## Логика корзины

Когда пользователь добавляет товар в корзину, приложение сначала проверяет его session.

Session используется для определения корзины пользователя.

Если товара ещё нет в корзине, создаётся новая запись `cart_item`.

Если товар уже находится в корзине, значение `amount` увеличивается на единицу.

## Адаптивный дизайн

Сайт адаптирован для работы как на компьютерах, так и на мобильных устройствах.

На больших экранах товары отображаются в три колонки.

На мобильных устройствах товары отображаются в одну колонку.

Также под маленькие экраны адаптируются:

* header
* навигация
* hero-секция
* магазин
* корзина
* форма заказа
* footer

## Запуск проекта через XAMPP

1. Установить XAMPP.
2. Запустить **Apache**.
3. Запустить **MySQL**.
4. Создать базу данных MySQL.
5. Импортировать необходимые таблицы.
6. Скопировать проект в папку `htdocs`.

Например:

```text
C:\xampp\htdocs\verkkokauppa
```

7. Открыть проект в браузере:

```text
http://localhost/verkkokauppa/
```

---

## Структура проекта

Примерная структура проекта:

```text
verkkokauppa/
│
├── index.php
├── shop.php
├── cart.php
├── order.php
├── orders.php
│
├── login.php
├── register.php
├── logout.php
│
├── style.css
│
├── logo.png
├── jake-gard-CetB-bTDBtY-unsplash.jpeg
│
└── README.md
```

## Project Goal

The main goal of Tuottajamarket is to create a simple and user-friendly online marketplace where customers can purchase locally produced food directly through a web application.

The project combines user authentication, product browsing, category filtering, shopping cart functionality and order management into one application.
