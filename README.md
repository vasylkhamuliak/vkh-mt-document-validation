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
