# SIMS update – 13 Dec 2026 (rounds 1 to 4 and final passes)

Copy these files over the `sims_branch` checkout (commit d421e71), then:

1. Delete these files (no longer used): `resources/views/partials/sort_buttons.blade.php`, `public/icons/sort-a-z.svg`,
   `public/icons/sort-z-a.svg`, `public/icons/file-sparkle.svg`, `public/icons/filter.svg`.
2. Run `php artisan migrate` to add the new columns (students: last/first/middle name, gender, date of birth,
   contact number, email; courses: capacity; users: designation). The "Unknown column 'designation'" error on Add user
   means this step has not run yet on that database.
3. Run `php artisan view:clear`.

Round 4 adds bulk delete on students, courses, subjects, enrollments and users. Export CSV and Print use the ticked rows.
Select-all covers only the rows on the page; Users has one table per role, so each has its own select-all.

Final passes: search fields and dropdowns grow with the window, the search button is wider, primary buttons are solid
black and scale with the window, pagination arrows sit on a grey circle, user filter pills lift on hover, button shadows
match the panels. README.md is now a step-by-step setup guide.

Student IDs are exactly 8 digits. Demo IDs are 20240001 to 20240003.

The full change is in commit 4ccc76b (also in `sims-update.patch`, apply with `git apply sims-update.patch`).
