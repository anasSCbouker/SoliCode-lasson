# Professional Commit Messages

## Lesson Goal

This lesson explains how to create safe and professional Git commits.

Before creating a commit, we must:

1. Check the changed files.
2. Read the exact changes.
3. Search for sensitive information.
4. Add only the required files.
5. Write a clear commit message.
6. Check the repository after the commit.

## What Is a Commit?

A commit is a saved version of the project.

It records a group of changes in the Git history.

Each commit must have a clear purpose.

A good commit should contain one task only.

This is called an atomic commit.

## What Is an Atomic Commit?

An atomic commit contains one clear change.

Good example:

```text
Add JSON data loading
```

Bad example:

```text
Add JSON loading, change colors, fix login, and update README
```

The bad example contains many unrelated tasks.

Each task should have its own commit.

## Step 1: Check the Repository

Run:

```bash
git status
```

This command shows:

- Modified files.
- New files.
- Deleted files.
- Staged files.
- Unstaged files.

Example:

```text
modified: fonctions.php
new file: data/articles.json
new file: data/categories.json
```

`git status` answers this question:

```text
Which files changed?
```

## Step 2: Read the Changes

Run:

```bash
git diff
```

This command shows the exact changed lines.

A line that starts with `+` was added.

A line that starts with `-` was removed.

`git diff` answers this question:

```text
What changed inside the files?
```

Always read the changes before using `git add`.

## Step 3: Check Sensitive Information

Sensitive information must never enter Git history.

Examples include:

- Passwords.
- API keys.
- Access tokens.
- Private keys.
- Database passwords.
- Email passwords.
- Secret configuration values.

Unsafe example:

```php
$password = "my-secret-password";
```

Unsafe example:

```php
$apiKey = "private-api-key";
```

Remove sensitive information before creating the commit.

Do not commit private `.env` files.

A secret can stay in Git history even after it is deleted in a later commit.

If a real secret is committed, it should be changed immediately.

## Step 4: Add the Required Files

Add one file:

```bash
git add path/to/file.php
```

Example:

```bash
git add fonctions.php
```

Add several related files:

```bash
git add fonctions.php
git add data/articles.json
git add data/categories.json
```

Adding exact files is safer than:

```bash
git add .
```

The command `git add .` adds every changed file.

It may add unrelated or private files by mistake.

## Step 5: Check the Staged Changes

After `git add`, run:

```bash
git diff --cached
```

This command shows the changes prepared for the next commit.

It answers this question:

```text
What will enter the commit?
```

Check the staged changes again.

Make sure they contain:

- The correct files.
- The correct code.
- No passwords.
- No API keys.
- No unrelated changes.

## Step 6: Write a Professional Commit Message

A commit message should be:

- Short.
- Clear.
- Specific.
- Written in the imperative form.
- Related to one task.

Basic format:

```text
type: clear action
```

## Feature Commit

Use `feat:` for a new feature.

Example:

```bash
git commit -m "feat: load blog data from JSON files"
```

Another example:

```bash
git commit -m "feat: add article categories"
```

## Fix Commit

Use `fix:` for a bug correction.

Example:

```bash
git commit -m "fix: handle missing JSON files"
```

Another example:

```bash
git commit -m "fix: correct article count"
```

## Documentation Commit

Use `docs:` for documentation changes.

Example:

```bash
git commit -m "docs: update project instructions"
```

Another example:

```bash
git commit -m "docs: explain installation steps"
```

## Good Commit Messages

```text
feat: add article search
feat: load categories from JSON
fix: prevent error when data file is missing
fix: correct average calculation
docs: update project setup guide
```

## Bad Commit Messages

```text
update
changes
work
final
test
fix things
new version
my project
```

These messages do not explain the change.

## Imperative Form

Use a direct action after the prefix.

Good:

```text
feat: add article filters
fix: correct category name
docs: update setup guide
```

Avoid:

```text
feat: added article filters
fix: corrected category name
docs: updated setup guide
```

## Step 7: Create the Commit

After checking the staged changes, create the commit:

```bash
git commit -m "feat: load blog data from JSON files"
```

Git saves the staged changes in the project history.

## Step 8: Check the Final Status

Run:

```bash
git status
```

A clean result looks like this:

```text
nothing to commit, working tree clean
```

This means there are no uncommitted changes.

## Complete Safe Workflow

```bash
git status
git diff
git add fonctions.php
git add data/articles.json
git add data/categories.json
git diff --cached
git commit -m "feat: load blog data from JSON files"
git status
```

## Practical Example

The task is to load blog data from JSON files.

The related files are:

```text
fonctions.php
data/articles.json
data/categories.json
```

First, check the repository:

```bash
git status
```

Read the changes:

```bash
git diff
```

Check that no password or API key is present.

Add the related files:

```bash
git add fonctions.php
git add data/articles.json
git add data/categories.json
```

Read the staged changes:

```bash
git diff --cached
```

Create one atomic commit:

```bash
git commit -m "feat: load blog data from JSON files"
```

Check the final state:

```bash
git status
```

## Command Summary

| Command | Purpose |
|---|---|
| `git status` | Show changed and staged files |
| `git diff` | Show unstaged changes |
| `git add file` | Prepare one file for the commit |
| `git diff --cached` | Show staged changes |
| `git commit -m "message"` | Create a commit |
| `git status` | Check the repository again |

## Final Checklist

Before every commit, check these points:

- I ran `git status`.
- I ran `git diff`.
- I read the added lines.
- I found no password.
- I found no API key.
- I found no access token.
- I added only related files.
- I ran `git diff --cached`.
- My commit contains one task.
- My commit message is short and clear.
- My message starts with `feat:`, `fix:`, or `docs:`.
- I ran `git status` after the commit.

## Glossary

### Git Diff

A command that shows added and removed lines.

### Staged File

A file prepared for the next commit.

### Atomic Commit

A commit that contains one clear task.

### Sensitive Information

Private information that must not be stored in Git.

Examples include passwords, API keys, and tokens.

### Commit Convention

A clear format used to write consistent commit messages.

Examples include `feat:`, `fix:`, and `docs:`.