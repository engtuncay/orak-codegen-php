# Orak Code Generator

Orak Code Generator is a web-based code generation tool built with PHP and CodeIgniter 4. It reads a DML (data model) spreadsheet or CSV file and generates FiCol-related boilerplate classes and database DDL. It can also read table metadata from a configured database profile and export it as CSV for use as DML input.

![home-orak-code-gen](./readme-assets/ss-home-orak-codegen.jpg)

## Features

- Read DML data from `.xlsx`, `.xls`, and `.csv` files.
- Select an entity from the imported DML and generate boilerplate for:
  - C#, PHP, Java, TypeScript, and JavaScript: FiCol, FiMeta, and FkbCol classes.
  - Java: FiCol (`FicClass`) output.
- Generate table creation or alteration SQL for SQL Server and MySQL, and table creation SQL for SQLite.
- Retrieve table metadata and table lists from a configured database profile.
- Run utility commands to export table metadata or generate CUID, UID, and SFID values.
- Download the included [DML spreadsheet template](public/assets/doc/DML-Template-v3.xlsx).

Generated code is displayed in the web interface, where it can be copied for use in your project.

## Requirements

- PHP 8.1 or later.
- Composer.
- PHP extensions required by CodeIgniter 4 and PhpSpreadsheet, including PDO and a PDO driver for the database you use.
- A database connection configured for database-backed commands.

## Getting Started

1. Install the PHP dependencies:

   ```sh
   composer install
   ```

2. Copy `.env.example` to `.env` and configure the application settings, including `app.baseURL`.

3. Configure the database profiles you intend to use in `.env`. Set `fapDbProfiles` to a comma-separated list of profile names, then provide connection settings for each profile:

   ```ini
   fapDbProfiles = 'local'
   database.local.hostname = localhost
   database.local.username = your_username
   database.local.password = your_password
   database.local.database = your_database
   database.local.dbType = your_database_type
   ```

   The `dbType` value must match the database type recognized by the Oraksoft PHP utilities used by this project. Keep credentials out of source control.

4. Start the development server:

   ```sh
   php spark serve --port 9281
   ```

5. Open `http://localhost:9281`.

The web server document root should point to the project's `public` directory.

## Using the Application

1. Choose a DML file (`.xlsx`, `.xls`, or `.csv`) and select **Read DML**.
2. Select the entity and the target language or SQL operation.
3. Select **Generate Code** to display the generated output.
4. Use the **Db Profile** and **Custom Command** fields for database metadata and utility commands.

### Utility commands

Enter commands in the application's **Custom Command** field. Supported commands include:

| Command | Purpose | Example |
| --- | --- | --- |
| `dml` | Export a table's column metadata as CSV | `--cmd dml --table TABLENAME --prefix pref` |
| `table-list` | Retrieve the table list for the selected database profile | `--cmd table-list` |
| `cuid` | Generate CUID values | `--cmd cuid --count 30` |
| `uid` | Generate UID values | `--cmd uid --count 50` |
| `sfid` | Generate SFID values | `--cmd sfid --count 50` |

The `dml` command returns a CSV file. You can use that metadata as input to the DML-reading and code-generation workflow.

## Database Metadata Support

Database connections are selected by profile. Table and column metadata introspection is currently implemented for SQL Server; the MySQL introspection branch is not implemented yet. This is separate from generating MySQL DDL from an uploaded DML file.

## Development

Useful Composer scripts:

```sh
composer test
composer phpcs
```

To rebuild/watch the Tailwind CSS output while developing the UI:

```sh
pnpm install
pnpm run buiwc-tw-ocg
```

## Dependencies

- orak-util-php : https://github.com/engtuncay/orak-util-php

You should install the orak-util-php utility library  PHP utilities via Composer or include them in your project. That util library provides the FiCol, FiMeta, FkbCol,Fkb and Fdr classes used by this project.

## License

This project is distributed under the MIT license. See [LICENSE](LICENSE).