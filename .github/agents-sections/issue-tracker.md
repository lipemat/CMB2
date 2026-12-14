# Issue tracker: GitHub

https://github.com/lipemat/CMB2/issues

Tickets and plans for this repo live as GitHub issues on the `lipemat/CMB2` fork. Use the `gh` CLI for all operations and pass `-R lipemat/CMB2` to every `gh issue` command: this clone also has an `upstream` remote (`CMB2/CMB2`), which `gh` picks when it infers the repo.

## Lifecycle

Every issue and ticket carries exactly one lifecycle state, applied as a label of the same name:

| State | Meaning | Set by |
| --- | --- | --- |
| `ready` | Available to pick up. | `plan-save`, `plan-to-tickets` |
| `in-progress` | Being implemented right now. | `plan-implement` |
| `pending-qa` | Ready for qa. Not a blocker. | `plan-implement` |

Moving an item to a state means removing the state label it currently holds and adding the new one.

`pending-qa` is terminal for the skills. Release is manual, so no skill closes an issue or moves it past this state; closing after release is the human's call.

## Conventions

- Use the `gh issue` commands, with `-R lipemat/CMB2`, for all operations (create, view, list, edit, comment, close, labels, `--parent` for sub-issues).

## When a skill says "publish to the issue tracker"

Create a GitHub issue on `lipemat/CMB2`.

## When a skill says "link the branch to the issue"

GitHub's API can only link a branch while creating it (`createLinkedBranch`), so create the remote branch through the issue: `gh issue develop <number> -R lipemat/CMB2 --name <branch> --base <default-branch>`. The local branch of the same name then pushes onto it.

## When a skill says "fetch the relevant ticket"

Run `gh issue view <number> -R lipemat/CMB2`. When the ticket is a sub-issue, fetch its parent the same way.
