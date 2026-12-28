# tengbot/unlimited-ai-image-prompt-lint

Lightweight MIT PHP helper for validating commercial 1K AI image prompts before submitting generation jobs, designed alongside [Unlimited AI Image](https://unlimitedaiimage.com/).

## Install

```bash
composer require tengbot/unlimited-ai-image-prompt-lint
```

## Usage

```php
<?php
use Tengbot\PromptLint\PromptLint;

$report = PromptLint::lint('Minimal matte ceramic coffee mug on warm oak desk, soft window light, 50mm lens', '4:3');
// ['ok' => true, 'words' => 14, 'issues' => []]
```

## License

MIT
