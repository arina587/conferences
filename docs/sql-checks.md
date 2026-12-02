\# Практика 4. Проверка базы данных conferences



\## 1. Заполнение справочников



```sql

SELECT id, name FROM roles ORDER BY id;

SELECT id, name FROM rooms ORDER BY id;

SELECT id, name FROM payment\_methods ORDER BY id;

SELECT id, name FROM statuses ORDER BY id;

```



| Справочник | Полученный результат |

|---|---|

| roles | 1 — user, 2 — admin |

| rooms | 1 — Аудитория, 2 — Коворкинг, 3 — Кинозал |

| payment\_methods | 1 — При очном посещении, 2 — Переводом по СБП |

| statuses | 1 — Новая, 2 — Мероприятие назначено, 3 — Завершено |



\## 2. Администратор и повторный запуск скрипта



```sql

SELECT u.login, r.name AS role, u.password\_hash

FROM users u

JOIN roles r ON r.id = u.role\_id

WHERE u.login = 'Conf2027';

```



Получена одна строка. Логин — Conf2027, роль — admin.

В поле password\_hash хранится хеш пароля.



После повторного запуска bin/create\_admin.php выполнен запрос:



```sql

SELECT COUNT(\*) AS admin\_count FROM users WHERE login = 'Conf2027';

```



Результат: admin\_count = 1. Повторный запуск сохранил одну учётную запись.





\### 3. Заявка с несуществующим пользователем



```sql

INSERT INTO bookings (user\_id, room\_id, start\_date, payment\_method\_id)

VALUES (9999, 1, '2027-03-01', 1);

```



Результат — `ERROR 1452 (23000)`. Внешний ключ `fk\_bookings\_user` связывает

`bookings.user\_id` с `users.id`. Пользователя с id 9999 нет, поэтому заявка не добавлена.





\### 4. Статус новой заявки по умолчанию



```sql

INSERT INTO bookings (user\_id, room\_id, start\_date, payment\_method\_id)

SELECT id, 1, '2027-03-01', 1

FROM users

WHERE login = 'Conf2027';



SELECT b.id, s.name AS status

FROM bookings AS b

JOIN statuses AS s ON s.id = b.status\_id

WHERE b.id = LAST\_INSERT\_ID();

```



Результат — создана одна заявка. Запрос вернул `id = 2`, `status = Новая`.





\### 5. Список заявок с названиями из справочников



```sql

SELECT b.id, u.login, rm.name AS room, b.start\_date,

&#x20;      pm.name AS payment, s.name AS status

FROM bookings AS b

JOIN users AS u ON u.id = b.user\_id

JOIN rooms AS rm ON rm.id = b.room\_id

JOIN payment\_methods AS pm ON pm.id = b.payment\_method\_id

JOIN statuses AS s ON s.id = b.status\_id

ORDER BY b.created\_at DESC;

```



Запрос вернул одну строку.



| id | login | room | start\_date | payment | status |

|---|---|---|---|---|---|

| 2 | Conf2027 | Аудитория | 2027-03-01 | При очном посещении | Новая |

