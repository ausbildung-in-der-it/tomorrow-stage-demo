---
description: Project context for the LernNuggets learning platform
globs: ["**/*"]
---

# LernNuggets Platform

This is a learning platform that provides compact ~5 minute learning units ("Lerneinheiten") with knowledge nuggets and quizzes.

## Tech Stack
- Laravel 13 + Inertia.js v3 + Vue 3 + TypeScript
- Tailwind CSS v4 + shadcn-vue components
- Laravel AI SDK (`laravel/ai`) with Anthropic provider
- SQLite database

## Existing Architecture

### Database Schema
The `learning_sessions` table stores learning units:
- `topic` (string) - the learning topic
- `status` (string) - "clarifying", "generating", "completed"
- `clarifying_questions` (json) - array of `{question, placeholder}` objects
- `answers` (json) - array of user answer strings
- `content` (json, cast to array) - structured learning content (NOT markdown)
- `quiz` (json, cast to array) - array of quiz questions
- `sources` (json) - source references

### Content Structure (stored in `content` column)
```json
{
  "introduction": "string",
  "learning_objectives": ["string"],
  "nuggets": [
    {
      "emoji": "🎯",
      "title": "string",
      "content": "string",
      "key_insight": "string",
      "example": "string"
    }
  ],
  "key_takeaways": ["string"],
  "sources": [{"title": "string", "url": "string"}]
}
```

### Quiz Structure (stored in `quiz` column)
```json
[
  {
    "question": "string",
    "options": ["A", "B", "C", "D"],
    "correct_index": 0,
    "explanation": "string"
  }
]
```

### Frontend Pages
- `Home.vue` - Overview of available learning sessions
- `Session/Show.vue` - Displays a learning unit with structured content blocks + interactive quiz

### UI Components Available
shadcn-vue: Button, Card, Input, Textarea, Badge, Separator, ScrollArea, Skeleton

### Important Conventions
- Content language matches the topic language (German topics = German content)
- Use `laravel/ai` agents with `HasStructuredOutput` for structured data
- Use `WebSearch` provider tool for factual research
- Always run `vendor/bin/pint --dirty --format agent` after PHP changes
- Always run `npm run lint` and `npm run build` after frontend changes
