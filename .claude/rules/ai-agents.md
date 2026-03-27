---
description: Guidelines for building AI agents with laravel/ai
globs: ["app/Ai/**/*", "app/Http/Controllers/**/*"]
---

# Laravel AI Agent Patterns

## Creating Agents
```bash
php artisan make:agent AgentName --structured --no-interaction
```

## Agent with Structured Output + Tools
```php
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Attributes\MaxSteps;
use Laravel\Ai\Attributes\MaxTokens;
use Laravel\Ai\Attributes\Provider;
use Laravel\Ai\Attributes\Temperature;
use Laravel\Ai\Attributes\Timeout;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Enums\Lab;
use Laravel\Ai\Promptable;
use Laravel\Ai\Providers\Tools\WebSearch;

#[Provider(Lab::Anthropic)]
#[MaxTokens(4096)]
#[MaxSteps(10)]
#[Temperature(0.5)]
#[Timeout(120)]
class MyAgent implements Agent, HasStructuredOutput, HasTools
{
    use Promptable;

    public function instructions(): string { return '...'; }

    public function schema(JsonSchema $schema): array
    {
        return [
            'name' => $schema->string()->required(),
            'items' => $schema->array()->items(
                $schema->object([
                    'title' => $schema->string()->required(),
                    'count' => $schema->integer()->min(0)->required(),
                ])
            )->min(1)->max(5)->required(),
        ];
    }

    public function tools(): iterable
    {
        return [(new WebSearch)->max(5)];
    }
}
```

## Schema API (IMPORTANT - correct method chaining)
- `$schema->array()` takes NO parameters - use `.items()` and `.min()/.max()` as method chain
- `$schema->object([...])` takes an array of properties
- `$schema->string()->required()`, `$schema->integer()->min(0)->max(10)->required()`
- WRONG: `$schema->array(items: ...)` - this will throw an error!

## Prompting an Agent
```php
// Structured output
$response = (new MyAgent)->prompt('...');
$response['name']; // access like array

// Non-structured (text)
$response = (new MyAgent)->prompt('...');
$response->text; // the text response
```
