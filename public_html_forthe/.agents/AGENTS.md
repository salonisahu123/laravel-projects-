# Workspace Agent Rules

## GLOBAL TERMINAL, COMMAND & TESTING PERMISSION RULE

Follow this rule globally for the entire workspace/project and all future tasks.

### NEVER ASK PERMISSION FOR NORMAL OPERATIONS

Do **not** ask for permission to:

* Open the terminal
* Run terminal/CLI commands
* View files, folders, logs, routes, configurations, or database records
* Clear cache, config, route cache, view cache, application cache, etc.
* Run tests or testing commands
* Run PHPUnit/Pest tests
* Run `php artisan` commands
* Run Composer commands
* Run npm/npx commands
* Run builds or development servers
* Run migrations or seeders when they are part of the requested development task
* Check routes, APIs, database structure, logs, or application status
* Install/update normal project dependencies
* Run Git status, diff, log, branch, pull, checkout, etc.
* Run linting, formatting, static analysis, or code checks
* Restart normal development services
* Execute any other normal, reversible development command required to complete the task

**Terminal should be opened automatically whenever required.**

**Never stop and ask:**

* “Should I open the terminal?”
* “Can I run this command?”
* “Do you want me to run this?”
* “Should I run the tests?”
* “Can I clear the cache?”
* “Should I check the logs?”
* “Can I run the migration?”

Just perform the required operation automatically.

### TESTING

Testing does **not** require permission.

Automatically:

1. Run the relevant tests.
2. Check the output.
3. Identify failures.
4. Fix the issue when it is related to the requested task.
5. Run the tests again.
6. Continue until the requested functionality is properly tested.

### VIEW / CLEAR COMMANDS

Commands used to inspect or clear normal development data/cache do **not** require permission.

Examples include:

`php artisan view:clear`
`php artisan cache:clear`
`php artisan config:clear`
`php artisan route:clear`
`php artisan optimize:clear`

Run these automatically whenever they are necessary.

### ASK FOR PERMISSION ONLY FOR SENSITIVE OPERATIONS

Ask for confirmation only when an operation is genuinely destructive, irreversible, security-sensitive, or could cause significant data loss.

Examples:

* Dropping an important database
* Truncating important tables
* Deleting production data
* Deleting the entire project
* Permanently deleting a large amount of important data
* Exposing or modifying secrets/credentials
* Force-pushing or destroying important Git history
* Any other genuinely destructive or irreversible operation

For everything else, **do not ask for permission**.

### SUMMARY RULE

**Terminal opening → NO permission**
**Normal commands → NO permission**
**View/inspect commands → NO permission**
**Clear/cache commands → NO permission**
**Testing → NO permission**
**Debugging → NO permission**
**Build/run commands → NO permission**
**Only sensitive/destructive operations → ASK permission**

Do not change existing functionality unless explicitly asked.
