# Spec Delta

## Purpose

Lets a site work in its own time zone: moments are stored in UTC and shown to people in the site time zone, while calendar values entered by editors stay exactly as typed.

## ADDED Requirements

### Requirement: Site time zone setting
The system SHALL have one time zone of the site, set by configuration (environment `APP_TIMEZONE`). When it is not set, the application time zone SHALL be used, and no date SHALL look different from before. The setting SHALL NOT change the zone in which values are stored.

#### Scenario: Not set
- **WHEN** `APP_TIMEZONE` is not set and the application time zone is UTC
- **THEN** every date is shown and entered in UTC

#### Scenario: Set
- **WHEN** `APP_TIMEZONE` is `Europe/Kyiv`
- **THEN** a node published at 07:00 UTC on a winter day is shown to people as 09:00, and the stored value stays 07:00

### Requirement: Service dates are shown in the site time zone
The service dates `created_at`, `updated_at`, `published_at` and `unpublished_at` SHALL be shown in the site time zone on every admin page that shows them, including the node and menu item forms, the node table, the media library and the dashboard. The viewer's browser time zone SHALL NOT affect them.

#### Scenario: Winter and summer offset
- **WHEN** the site zone is `Europe/Kyiv` and two nodes have `published_at` 07:00 UTC, one in December and one in July
- **THEN** they are shown as 09:00 and 10:00

#### Scenario: Browser in another zone
- **WHEN** an editor whose browser is in `America/New_York` opens the dashboard of a site in `Europe/Kyiv`
- **THEN** the times are those of `Europe/Kyiv`

#### Scenario: Date changes with the zone
- **WHEN** a file was uploaded at 23:30 UTC on the 28th of December and the site zone is `Europe/Kyiv`
- **THEN** the media library shows the 29th of December

### Requirement: Service dates are entered in the site time zone
A date typed into the publication window of a node or a menu item SHALL be read as the time of the site time zone and stored as the same moment in UTC. Opening a stored item and saving it without changes SHALL keep its stored dates, except for the hour repeated at the end of summer time.

#### Scenario: Entering a publication date
- **WHEN** the site zone is `Europe/Kyiv` and an editor saves a node with the publication date 29 December 09:00
- **THEN** the stored `published_at` is 29 December 07:00 UTC, and the node becomes visible at that moment

#### Scenario: Current moment in the create form
- **WHEN** an editor opens the create form at 12:00 UTC in a site zone two hours ahead
- **THEN** the publication date is filled with 14:00, and the state badge shows "Published"

#### Scenario: Resave without changes
- **WHEN** an editor saves an existing node without touching its dates
- **THEN** `published_at` and `unpublished_at` keep their stored moments

### Requirement: Calendar values are not converted
The values of `date` and `datetime` fields SHALL be stored, shown in the admin panel and given to templates exactly as they were typed, whatever the site time zone is.

#### Scenario: Time of an event
- **WHEN** the site zone is `Europe/Kyiv` and an editor types 18:30 into a `datetime` field
- **THEN** the stored value, the form, the node table and the public page all show 18:30

#### Scenario: Offset for machines
- **WHEN** the default theme prints a `datetime` value 18:30 of a winter day on a site in `Europe/Kyiv`
- **THEN** the visible text is 18:30 and the machine-readable attribute is 18:30 with the offset `+02:00`

### Requirement: Today of the site
Where the system compares a date with "today", today SHALL be the current calendar day of the site time zone. A service date SHALL be compared with the moment at which that day begins; a calendar value SHALL be compared with the calendar day.

#### Scenario: Calendar value just after local midnight
- **WHEN** it is 01:00 on 29 December in `Europe/Kyiv` (23:00 UTC on the 28th) and the not-past selection is made by a `date` field
- **THEN** a node dated 28 December is past and a node dated 29 December is not

#### Scenario: Service date as the archive date
- **WHEN** the same moment and the selection is made by `unpublished_at`
- **THEN** a node whose display ended at 21:00 UTC on the 28th is past, and one that ends at 23:00 UTC on the 28th is not
