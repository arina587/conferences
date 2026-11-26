\# Практика 3. Проект схемы базы данных



\## Портал «Конференции.РФ»



\### 1. Что встречается в описании портала



Пользователь, администратор, помещение, конференция, заявка на бронирование,

способ оплаты, статус заявки, отзыв.



\### 2. Таблицы портала и их назначение



Основные таблицы:



\- users — учётные записи пользователей, включая администратора.

\- bookings — заявки на бронирование: кто подал заявку, какое помещение выбрал и на какую дату.

\- reviews — отзывы пользователей о проведённых мероприятиях. Каждый отзыв относится к конкретной заявке.



Справочники:



\- roles — роли пользователей: user и admin.

\- rooms — помещения для бронирования: аудитория, коворкинг, кинозал.

\- payment\_methods — способы оплаты: при очном посещении или переводом по СБП.

\- statuses — статусы заявки: «Новая», «Мероприятие назначено», «Завершено».





\### 3. Поля, типы данных и ограничения



\#### users — пользователи



| Поле | Тип данных | Ограничения и назначение |

|---|---|---|

| id | INT UNSIGNED | PRIMARY KEY, AUTO\_INCREMENT. Уникальный номер пользователя, который база присваивает сама. |

| login | VARCHAR(50) | NOT NULL, UNIQUE. Обязательный логин, уникальный для каждого пользователя. |

| password\_hash | VARCHAR(255) | NOT NULL. Хеш пароля для проверки при входе. |

| full\_name | VARCHAR(150) | NOT NULL. Фамилия, имя и отчество. |

| phone | VARCHAR(20) | NOT NULL. Телефон в формате 8(XXX)XXX-XX-XX. |

| email | VARCHAR(100) | NOT NULL. Адрес электронной почты. |

| role\_id | TINYINT UNSIGNED | NOT NULL, FOREIGN KEY → roles.id. Ссылка на роль пользователя. |





\#### bookings — заявки на бронирование



| Поле | Тип данных | Ограничения и назначение |

|---|---|---|

| id | INT UNSIGNED | PRIMARY KEY, AUTO\_INCREMENT. Номер заявки. |

| user\_id | INT UNSIGNED | NOT NULL, FOREIGN KEY → users.id. Кто подал заявку. |

| room\_id | TINYINT UNSIGNED | NOT NULL, FOREIGN KEY → rooms.id. Какое помещение бронируют. |

| payment\_method\_id | TINYINT UNSIGNED | NOT NULL, FOREIGN KEY → payment\_methods.id. Какой способ оплаты выбран. |

| status\_id | TINYINT UNSIGNED | NOT NULL, FOREIGN KEY → statuses.id. Текущий статус. При создании заявки выбирается статус «Новая». |

| start\_date | DATE | NOT NULL. Дата начала мероприятия. |

| created\_at | DATETIME | NOT NULL, DEFAULT CURRENT\_TIMESTAMP. Дата и время создания заявки заполняются автоматически. |





\#### reviews — отзывы о мероприятиях



| Поле | Тип данных | Ограничения и назначение |

|---|---|---|

| id | INT UNSIGNED | PRIMARY KEY, AUTO\_INCREMENT. Номер отзыва. |

| booking\_id | INT UNSIGNED | NOT NULL, FOREIGN KEY → bookings.id, UNIQUE. Заявка, к которой относится отзыв. |

| text | TEXT | NOT NULL. Текст отзыва о проведённом мероприятии. |

| created\_at | DATETIME | NOT NULL, DEFAULT CURRENT\_TIMESTAMP. Дата и время добавления отзыва. |





\#### Справочники



| Таблица | Поле | Тип данных | Ограничения и назначение |

|---|---|---|---|

| roles | id | TINYINT UNSIGNED | PRIMARY KEY, AUTO\_INCREMENT. Номер роли. |

| roles | name | VARCHAR(20) | NOT NULL, UNIQUE. Название роли: user или admin. |

| rooms | id | TINYINT UNSIGNED | PRIMARY KEY, AUTO\_INCREMENT. Номер помещения. |

| rooms | name | VARCHAR(100) | NOT NULL, UNIQUE. Название помещения: аудитория, коворкинг или кинозал. |

| payment\_methods | id | TINYINT UNSIGNED | PRIMARY KEY, AUTO\_INCREMENT. Номер способа оплаты. |

| payment\_methods | name | VARCHAR(50) | NOT NULL, UNIQUE. Способ оплаты: при очном посещении или переводом по СБП. |

| statuses | id | TINYINT UNSIGNED | PRIMARY KEY, AUTO\_INCREMENT. Номер статуса. |

| statuses | name | VARCHAR(50) | NOT NULL, UNIQUE. Статус заявки: «Новая», «Мероприятие назначено» или «Завершено». |





\### 4. Связи между таблицами



| Связь | Внешний ключ → первичный ключ |

|---|---|

| Одна роль может быть назначена многим пользователям. | users.role\_id → roles.id |

| Один пользователь может подать много заявок. | bookings.user\_id → users.id |

| Одно помещение можно указать во многих заявках. | bookings.room\_id → rooms.id |

| Один способ оплаты можно выбрать во многих заявках. | bookings.payment\_method\_id → payment\_methods.id |

| Один статус может быть у многих заявок. | bookings.status\_id → statuses.id |

| У одной заявки может быть ноль или один отзыв. Каждый отзыв относится к одной заявке. | reviews.booking\_id → bookings.id; поле reviews.booking\_id уникально |





\### 5. Схема связей портала



```text

roles           (1) ─── (0..N) users

users           (1) ─── (0..N) bookings

rooms           (1) ─── (0..N) bookings

payment\_methods (1) ─── (0..N) bookings

statuses        (1) ─── (0..N) bookings

bookings        (1) ─── (0..1) reviews

```



Обозначения: 1 — ровно одна запись, 0..N — от нуля до многих,

0..1 — ни одной или одна запись.





\## Дополнительное задание. Запись клиентов в салон красоты



1\. Выделяю понятия из условия: салон, клиент, мастер, услуга, запись, время, статус.

2\. Оставляю пять таблиц: clients, masters, services, appointments и appointment\_statuses.

&#x20;  В этой модели салон один, а дата и время относятся к конкретной записи.

3\. Определяю, какие данные хранить в каждой таблице.



| Таблица | Зачем нужна | Поля |

|---|---|---|

| clients | Связаться с клиентом по поводу записи. | id, full\_name, phone |

| masters | Указать, к кому записался клиент. | id, full\_name |

| services | Выбрать услугу и узнать её длительность. | id, name, duration\_minutes |

| appointment\_statuses | Хранить допустимые статусы: «Новая», «Подтверждена», «Отменена». | id, name |

| appointments | Сохранить, кто, к кому, на какую услугу и когда записался. | id, client\_id, master\_id, service\_id, starts\_at, status\_id |



4\. Выделяю справочники: services — перечень услуг, appointment\_statuses — перечень статусов.

5\. Расставляю связи. Один клиент может записаться несколько раз, один мастер может принять много записей.

&#x20;  Одна услуга и один статус также могут встречаться во многих записях.

&#x20;  Поэтому внешние ключи хранятся в appointments:

&#x20;  client\_id → clients.id, master\_id → masters.id, service\_id → services.id,

&#x20;  status\_id → appointment\_statuses.id.







