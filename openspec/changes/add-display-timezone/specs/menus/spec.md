# Spec Delta

## MODIFIED Requirements

### Requirement: Visibility of an item by schedule
An item SHALL have the flag `is_active` (enabled by default) and optional `published_at` and `unpublished_at` (moments to the minute, entered in the site time zone, capability `site-timezone`). An empty date means the absence of the corresponding bound. An item SHALL be visible to the site when `is_active = true`, and `published_at` is empty or not later than the current moment, and `unpublished_at` is empty or later than the current moment. If both dates are set, `unpublished_at` SHALL be later than `published_at`, otherwise saving is rejected with a validation error for the field `unpublished_at`. The status SHALL be derived and not stored: "Disabled" (`is_active = false`, takes precedence over the dates), "Scheduled" (`published_at` in the future), "Expired" (`unpublished_at` in the past or equal to the current moment), otherwise "Published". Disabling an item does not change its dates. An item that is invisible SHALL hide its whole branch: its descendants are invisible regardless of their own flags and dates.

#### Scenario: Published item
- **WHEN** `is_active = true` and both dates are empty
- **THEN** the item is visible

#### Scenario: Scheduled item
- **WHEN** `published_at` is later than the current moment
- **THEN** the status is "Scheduled", the item is invisible, and it becomes visible when `published_at` arrives, without any action

#### Scenario: Scheduled removal
- **WHEN** `unpublished_at` has arrived
- **THEN** the status is "Expired", the item is invisible

#### Scenario: Disabled item
- **WHEN** `is_active = false`, and the dates correspond to the visibility range
- **THEN** the status is "Disabled", the item is invisible, the dates are not changed

#### Scenario: Contradictory interval
- **WHEN** `unpublished_at` is not later than `published_at`
- **THEN** saving is rejected with a validation error for the field `unpublished_at`

#### Scenario: Hidden branch
- **WHEN** the parent item is invisible, and its child is itself visible
- **THEN** the child is invisible to the site
