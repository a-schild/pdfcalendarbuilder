<?php

namespace aschild\PDFCalendarBuilder;

/**
 * Records the entries drawn during the last layout pass
 */
class RecordingCalendarBuilder extends CalendarBuilder {

    public array $drawn = [];

    protected function drawGridWithEntries(?array $newRowHeights): void {
        $this->drawn = [];
        parent::drawGridWithEntries($newRowHeights);
    }

    protected function drawEntry(CalendarEntry $calendarEntry) {
        $this->drawn[$calendarEntry->getDay()][] = $calendarEntry->getMessage();
        parent::drawEntry($calendarEntry);
    }
}

class CalendarBuilderEntryLimitTest extends \Codeception\Test\Unit {

    private function buildWithEntries(int $count, ?int $limit = null, ?string $moreText = null, ?string $outFile = null): RecordingCalendarBuilder {
        $cal = new RecordingCalendarBuilder(1, 2019, "Entry limit", true, 'mm', "A4");
        if ($limit !== null) {
            $cal->setMaxEntriesPerDay($limit);
        }
        if ($moreText !== null) {
            $cal->setMoreEntriesText($moreText);
        }
        $cal->startPDF();
        for ($i = 0; $i < $count; $i++) {
            $start = \DateTime::createFromFormat("Y-m-d H:i:s", "2019-01-15 10:00:00");
            $start->modify("+$i minutes");
            $end = clone $start;
            $end->modify("+30 minutes");
            $cal->addEntry($start, $end, "Entry $i", "black", "yellow");
        }
        $cal->addEntry(\DateTime::createFromFormat("Y-m-d H:i:s", "2019-01-16 09:00:00"),
                \DateTime::createFromFormat("Y-m-d H:i:s", "2019-01-16 10:00:00"), "Other day", "white", "blue");
        $cal->buildCalendar();
        if ($outFile !== null) {
            if (file_exists($outFile)) {
                unlink($outFile);
            }
            $cal->Output($outFile, "F");
            \PHPUnit\Framework\Assert::assertTrue(file_exists($outFile), "Output file missing");
        }
        return $cal;
    }

    public function testDefaultLimitIs100() {
        $cal = new CalendarBuilder(1, 2019, "Title");
        \PHPUnit\Framework\Assert::assertSame(100, $cal->getMaxEntriesPerDay());
    }

    public function testExactlyAtLimitHasNoMoreBox() {
        $cal = $this->buildWithEntries(100);
        \PHPUnit\Framework\Assert::assertCount(100, $cal->drawn[15]);
        \PHPUnit\Framework\Assert::assertNotContains('More...', $cal->drawn[15]);
    }

    public function testOverLimitIsTruncatedWithMoreBox() {
        $cal = $this->buildWithEntries(130);
        \PHPUnit\Framework\Assert::assertCount(101, $cal->drawn[15]);
        \PHPUnit\Framework\Assert::assertSame('Entry 0', $cal->drawn[15][0]);
        \PHPUnit\Framework\Assert::assertSame('Entry 99', $cal->drawn[15][99]);
        \PHPUnit\Framework\Assert::assertSame('More...', $cal->drawn[15][100]);
        \PHPUnit\Framework\Assert::assertSame(['Other day'], $cal->drawn[16]);
    }

    public function testCustomLimitAndText() {
        $cal = $this->buildWithEntries(8, 5, 'Weitere...', codecept_output_dir() . "MoreEntries.pdf");
        \PHPUnit\Framework\Assert::assertSame(
                ['Entry 0', 'Entry 1', 'Entry 2', 'Entry 3', 'Entry 4', 'Weitere...'],
                $cal->drawn[15]);
    }

    public function testInvalidLimitIsRejected() {
        $cal = new CalendarBuilder(1, 2019, "Title");
        $this->expectException(\InvalidArgumentException::class);
        $cal->setMaxEntriesPerDay(0);
    }
}
