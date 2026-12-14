# Ask the Ref

Ask the Ref is a web-based chatbot that answers common questions about soccer rules. It displays a welcome message, accepts questions through a chat interface, and looks up answers in a PostgreSQL database. Matching ignores capitalization and trailing question marks, periods, or exclamation points. Unknown questions receive a fallback response.

## Technology stack

- Frontend: HTML, CSS, and JavaScript
- Backend: PHP 8.4 with the `pgsql` extension
- Database: PostgreSQL 16
- Development tools: VS Code and pgAdmin

## Run locally

1. Create a PostgreSQL database named `soccer_chatbot`.
2. Open the database in pgAdmin and execute `schema.sql` to create and populate the FAQ table.
3. Check the host, port, and username in `db.php`. My PostgreSQL instance uses port `5433`.
4. From the project folder in PowerShell, enter your database password when prompted and start the PHP server:

   ```powershell
   $env:PGPASSWORD = (Get-Credential -UserName postgres -Message "Enter your PostgreSQL password").GetNetworkCredential().Password
   php -S 127.0.0.1:8001 -t .
   ```

5. Open http://127.0.0.1:8001/index.php.

## Predefined questions and answers

| Question | Answer |
| --- | --- |
| What is offside? | An offside position alone is not an offense. A player in that position can be penalized if they become involved in active play after a teammate plays or touches the ball. |
| How long is a soccer match? | A standard adult match has two 45-minute halves. The referee can add time at the end of each half for time lost during play. |
| How many players are on a soccer team? | Each team can have up to 11 players on the field, including one goalkeeper. |
| What does a yellow card mean? | A yellow card is a caution. A player who receives a second caution in the same match is sent off. |
| What does a red card mean? | A red card means the player is sent off. If the player was on the field, the team continues with one fewer player. |
| When is a penalty kick awarded? | A penalty kick is awarded when a player commits a direct-free-kick offense inside their own penalty area while the ball is in play. |
| When is a corner kick awarded? | A corner kick is awarded when the whole ball crosses the goal line, was last touched by a defender, and a goal was not scored. |
| When is a goal kick awarded? | A goal kick is awarded when the whole ball crosses the goal line, was last touched by an attacker, and a goal was not scored. |
| When is a throw-in awarded? | A throw-in is awarded to the opponents of the player who last touched the ball when the whole ball crosses the touchline. |
| What is an indirect free kick? | A goal can only be scored from an indirect free kick if the ball touches another player before entering the goal. |
| When does a goal count? | A goal counts when the whole ball crosses the goal line between the posts and under the crossbar, provided the scoring team committed no offense. |
| Can you be offside from a throw-in? | No. There is no offside offense if a player receives the ball directly from a throw-in, a goal kick, or a corner kick. |

## Challenges and solutions

- **PHP returned a 404.** I started the server with the `Module13` folder as its document root and tested the page at `127.0.0.1:8001`.
- **The database connection failed.** I checked the active PostgreSQL port in pgAdmin and updated `db.php` from `5432` to `5433`.
- **Users can type the same question in different ways.** I made the lookup case-insensitive and allowed common trailing punctuation to be omitted.

