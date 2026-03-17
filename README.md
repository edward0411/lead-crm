# Super Organics — Take Home Test

## Overview

This project is a simplified implementation of a B2B Lead CRM system built with Laravel.
The goal was to identify performance issues, improve data modeling, and implement a core feature while maintaining a pragmatic and scalable approach.



## Part 1 — Debug & Review

### What performance problem exists in this code?

The main issue is the **N+1 query problem**.

The controller retrieves all leads in a single query, but then executes an additional query per lead to fetch the assigned user.
This results in:

* 1 query for leads
* N additional queries for users

This pattern does not scale and leads to significant performance degradation as the dataset grows.

---

### How would you fix it in Laravel?

The issue can be resolved using **Eloquent relationships with eager loading**.

```php
Lead::with('user')->paginate(10);
```

This approach reduces the number of queries to a constant number and introduces pagination to prevent loading large datasets into memory.

---

### If the table grows to 1M leads, what database changes would you consider?

To support large-scale data:

* Add indexes:

  * `assigned_user_id`
* Enforce pagination and filtering at the query level
* Use selective queries (`select()`) to limit payload size
* Introduce caching (e.g., Redis) for frequently accessed data
* Use read replicas to scale read operations
* Consider table partitioning for very large datasets

---

## Part 2 — Data Modeling

### Table Design

**lead_notes**

| Column     | Type        |
| ---------- | ----------- |
| id         | bigint (PK) |
| lead_id    | FK          |
| user_id    | FK          |
| note       | text        |
| created_at | timestamp   |
| updated_at | timestamp   |

---

### Migration

```php
Schema::create('lead_notes', function (Blueprint $table) {
    $table->id();
    $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->text('note');
    $table->timestamps();

    $table->index(['lead_id', 'created_at']);
});
```

---

### How would you query the latest note for each lead efficiently?

Avoid querying inside loops.

Efficient approaches include:

* Using a subquery with `MAX(created_at)` grouped by `lead_id`
* Using constrained eager loading:

```php
Lead::with(['notes' => function ($query) {
    $query->latest()->limit(1);
}])->get();
```

This ensures minimal queries and prevents performance bottlenecks.

---

## Part 3 — Feature Implementation

### Endpoint

```
POST /api/leads/{lead}/notes
```

### Description

Creates a new note associated with a lead.

---

### Implementation Details

* Validation handled via **Form Request**
* Relationship-based creation using **Eloquent**
* A fallback `user_id` is used for demonstration purposes (authentication was intentionally out of scope)

---

### Example Controller

```php
public function store(StoreLeadNoteRequest $request, Lead $lead)
{
    $note = $lead->notes()->create([
        'note' => $request->note,
        'user_id' => 1
    ]);

    return response()->json([
        'data' => $note
    ], 201);
}
```

---

## Part 4 — Engineering Thinking

### If this CRM grows to 50 sales reps and 500k leads, what would you improve next?

* Introduce pagination, filtering, and search capabilities
* Optimize indexes based on real query patterns
* Implement caching strategies (Redis)
* Move heavy operations to queues (notifications, analytics)
* Introduce read replicas for scaling read operations
* Add monitoring and query performance analysis

---

### Where could AI automation help this CRM?

AI could enhance the system in multiple ways:

* Lead scoring (hot, warm, cold classification)
* Automatic summarization of notes
* Suggested next actions for sales reps
* Predictive conversion analysis
* Auto-generated follow-up emails

---

## Technical Decisions

* **Eloquent over Query Builder**
  Chosen for readability, maintainability, and built-in relationship handling.

* **No authentication implementation**
  As per instructions, authentication was out of scope. A fallback user is used for demonstration.

* **Indexes on `lead_id` and `created_at`**
  To optimize retrieval of recent notes.

* **Pagination in listing endpoints**
  Prevents memory and performance issues when scaling.

---

## How to Run the Project

```bash
git clone <repo-url>
cd lead-crm

composer install
cp .env.example .env
php artisan key:generate

php artisan migrate

php artisan serve
```

---

## Final Notes

The focus of this implementation was:

* Performance awareness
* Clean and maintainable architecture
* Pragmatic decision-making

The solution avoids overengineering while remaining scalable.
