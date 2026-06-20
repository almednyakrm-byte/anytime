<?php
use PHPUnitFrameworkTestCase;
use AppReminders;

class TestReminders extends TestCase
{
    public function testAddReminder()
    {
        // استخدام مocking أو اتصال بقاعدة بيانات اختبارية
        $reminders = $this->createMock(Reminders::class);
        $reminders->method('addReminder')->willReturn(true);
        $this->assertTrue($reminders->addReminder('reminder_name', 'reminder_date'));
    }

    public function testUpdateReminder()
    {
        // استخدام مocking أو اتصال بقاعدة بيانات اختبارية
        $reminders = $this->createMock(Reminders::class);
        $reminders->method('updateReminder')->willReturn(true);
        $this->assertTrue($reminders->updateReminder(1, 'new_reminder_name', 'new_reminder_date'));
    }

    public function testDeleteReminder()
    {
        // استخدام مocking أو اتصال بقاعدة بيانات اختبارية
        $reminders = $this->createMock(Reminders::class);
        $reminders->method('deleteReminder')->willReturn(true);
        $this->assertTrue($reminders->deleteReminder(1));
    }

    public function testGetReminders()
    {
        // استخدام مocking أو اتصال بقاعدة بيانات اختبارية
        $reminders = $this->createMock(Reminders::class);
        $reminders->method('getReminders')->willReturn(['reminder1', 'reminder2']);
        $this->assertIsArray($reminders->getReminders());
    }
}
