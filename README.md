# Validation component for a multi-tenant document processing platform

## Requirements
- PHP 8.1+
- Composer

## Installation
```bash
composer install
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
