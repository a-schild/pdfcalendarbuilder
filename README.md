# PDFCalendarBuilder
Generate pdf month calendars with autoscaling/sizing

With the addMonth() introduced in 1.0.8 you can generate a PDF containing
multiple months. Each month will be on it's own page then.

## Unique features
- The class can try to put everything on one page
- In an normal calendar, all rows have the same height
- This library can shrink/expand rows, so everything fits on one page.
See setResizeRowHeightsIfNeeded(true/false);

- If this is not enough, it can reduce the font size until everything fits on one page.
See setShrinkFontSizeIfNeeded(true/false);

## Additional options

- **Full time display**: Show times as `9:00` instead of `9h` with `setShowFullTime(true)`
- **Custom grid height**: Override the auto-calculated grid height with `overrideGridHeight($height)`, useful when embedding the calendar in a larger PDF layout
- **End time display**: Show entry end times with `setPrintEndTime(true)`
- **Categories**: Define categories with `addCategory($id, $name, $textColor, $bgColor)` and assign entries via `addEntryCategory()`. Call `printCategories()` before `buildCalendar()` to render a color legend at the bottom of the page.
- **Week start**: Set Monday as the first day of the week with `setWeekStarts(1)` (default is 0 for Sunday)
- **Entry limit per day**: At most 100 entries are drawn per day; further entries are replaced by a "More..." box. Change the limit with `setMaxEntriesPerDay($n)` and the text with `setMoreEntriesText($text)`
- **Font sizes**: Customize with `setTitleFontSize()`, `setHeaderFontSize()`, `setNumberFontSize()`, `setEventFontSize()`, `setCategoryFontSize()`

## Usage:
In your composer.json add the dependency:

```
    "require": {
        "php": "^8.2",
        "a-schild/pdfcalendarbuilder": "^2.0",
    }
```
### TCPDF 7 font assets (required since 2.0.0)
Version 2.x uses TCPDF 7, which does not ship font files. Generate them once after
every `composer install` / `composer update` (Composer replaces the package directory
on update and removes them), otherwise TCPDF fails with `unable to read file: helvetica.json`:

```
php vendor/tecnickcom/tc-lib-pdf-font/util/build_fonts.php
```

The script needs network access and Composer (it honours `COMPOSER_BINARY`). To automate it,
add it to your project's `composer.json`:

```
    "scripts": {
        "post-install-cmd": ["@php vendor/tecnickcom/tc-lib-pdf-font/util/build_fonts.php"],
        "post-update-cmd": ["@php vendor/tecnickcom/tc-lib-pdf-font/util/build_fonts.php"]
    }
```

Make sure the generated `vendor/tecnickcom/tc-lib-pdf-font/target/fonts/` directory is part of
your deployment. Stay on 1.0.16 if you must keep TCPDF 6.x (note: TCPDF 6.x has an unpatched
SSRF advisory and Composer blocks it by default).

### Security notes
- Entry messages, category names and titles are rendered as plain text (never as HTML), and the library
  never loads images, URLs or user-selected fonts.
- `output($name, $dest)` is passed straight to TCPDF `Output()`. With `F`, `FI` or `FD` the file is written to
  `$name`, so never build that path from user input.
- At most `setMaxEntriesPerDay()` entries (default 100) are drawn per day, which bounds the layout work per day.
  The total number of entries across the month is not limited, so cap it if entries come from untrusted users.

### Creating the class and generate calendar
```
$cal = new aschild\PDFCalendarBuilder\CalendarBuilder(1, 2019, "Calendar title", true, 'mm', 'A4');
$cal->startPDF();
$cal->addEntry($startDate, $endDate, "Entry 1", "#000000", "#fffff");
$cal->buildCalendar();
$cal->Output("calendar.pdf", "I");
```

### Creating the class and generate calendar for 3 months (Required version 1.0.7 or higher)
```
$cal = new aschild\PDFCalendarBuilder\CalendarBuilder(1, 2019, "Calendar title Jan", true, 'mm', 'A4');
$cal->startPDF();
$cal->addEntry($startDate1, $endDate1, "Entry 1", "#000000", "#ffffff");
$cal->buildCalendar();
$cal->addMonth(2, 2019, "Title for Feb");
$cal->addEntry($startDate2, $endDate2, "Entry 1", "#000000", "#ffffff");
$cal->buildCalendar();
$cal->addMonth(3, 2019, "Title for March");
$cal->addEntry($startDate3, $endDate3, "Entry 1", "#000000", "#ffffff");
$cal->buildCalendar();
$cal->Output("calendar.pdf", "I");
```

## Examples
- Empty calendar, no entries, just a month grid
  ![Empty calendar ](doc/img/calendar-empty.png)
- Overflowing boxes in normal libraries
  ![Box overflow in normal calendars](doc/img/calendar-overflow.png)
- Resize row heights to adapt space usage
  ![Resize rows height](doc/img/calendar-resize-row2.png)
- Resize row heights and shrink font size if needed
  ![Resize rows and shrink font](doc/img/calendar-resize-rows-shrink-fontsize.png)
- Day spanning events
  ![Events which span days](doc/img/calendar-day-spanning.png)

(C) 2019 - 2026 A.Schild

