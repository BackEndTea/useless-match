# No useless match 

A PHPStan rule to report match expressions with 2 arms, one of which is a default. As these could be an if/else instead.

## Installation

```bash
$ composer require backendtea/useless-match
```

If you also install [phpstan/extension-installer](https://github.com/phpstan/extension-installer) then you're all set!

<details>
  <summary>Manual installation</summary>

If you don't want to use `phpstan/extension-installer`, include rules.neon in your project's PHPStan config:

```
includes:
    - vendor/phpstan/backendtea/useless-match/rules.neon
```

</details>
