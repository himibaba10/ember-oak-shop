# Database content backups

Block patterns that live in the WordPress database, not in the theme. They are copies: editing a
pattern on the site does not update these files, so export again after a change.

## Restoring on another site

1. Go to Appearance > Editor > Patterns and import `patterns/scent-tile.json` first.
2. Import `patterns/find-your-scent.json`.
3. The second file points to the Scent tile as `"ref":19`, which is its ID on the original site.
   Replace 19 with the new Scent tile's ID, in the file before importing it.
