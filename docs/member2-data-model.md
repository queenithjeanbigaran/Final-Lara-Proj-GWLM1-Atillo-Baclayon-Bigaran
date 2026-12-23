# Member 2 data model

These tables follow the supplied ShelfWise ERD.

- `book_categories`: `id`, unique `name`, timestamps. One category has many books.
- `books`: nullable unique `isbn`, `title`, `author`, `book_category_id`, `total_copies`, timestamps. Each book belongs to one category.
- `member_types`: unique `code`, `name`, `borrow_limit`, timestamps. One member type has many library members.
- `library_members`: unique `member_code`, `full_name`, unique `email`, nullable `contact_number`, `member_type_id`, timestamps. Each member belongs to one member type.

The foreign keys on books and library members restrict deletion while referenced. This prevents deleting categories or member types that are currently assigned. Controllers additionally prevent deleting books/members that have Member 3 reservation or borrowing history when those models/tables exist.
