# Validation component for a multi-tenant document processing platform

## Requirements
- PHP 8.1+
- Composer

## Installation
```bash
composer install
```

## Demo
Validates every file in example-files/ with the rules of its tenant
```bash
composer demo
```

## Run tests
```bash
composer test # PHPUnit tests
composer test -- --testdox #See each test
```

## Code quality
```bash
composer analyse # PHPStan static analysis
composer cs      # check code style
composer cs:fix  # fix code style
```

## Example files
They are in folder `example-files`. Have `json` format like this:
```json
{
    "id": "1",
    "tenantId": "tenant-1",
    "content": "Some content in doc file",
    "metadata": {
        "author": "Vasyl",
        "title": "Vasyl's document"
    }
}
```

## Brief design reasoning
This is a validation component for a multi-tenant document processing platform. Every rule has its own class and implements `ValidationRuleInterface`, so a new rule is just a new class.

Each tenant has its own list of rules (`TenantRuleInterface`). The validator runs all rules of the document's tenant and returns all errors at once. Tenants without their own rules get the default rules.

A bad document returns errors, not exceptions. We imitate all types of documents with JSON files in the `example-files` folder.
