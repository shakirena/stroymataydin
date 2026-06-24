<?php

namespace tests\codeception\unit\components;

use Yii;
use yii\codeception\TestCase;
use app\components\FinancialHelper;

class FinancialHelperTest extends TestCase
{
    public function testApplyCoefficientForGuest()
    {
        // Guest user (not logged in) — returns amount unchanged
        $result = FinancialHelper::applyCoefficient(1000.00);
        $this->assertEquals(1000.00, $result);
    }

    public function testGetCoefficientReturnsFloat()
    {
        $coefficient = FinancialHelper::getCoefficient();
        $this->assertInternalType('float', $coefficient);
        $this->assertGreaterThan(0, $coefficient);
        $this->assertLessThanOrEqual(1.0, $coefficient);
    }

    public function testSaveCoefficientPersists()
    {
        FinancialHelper::saveCoefficient(0.75);
        $coefficient = FinancialHelper::getCoefficient();
        $this->assertEquals(0.75, $coefficient);

        // Restore default
        FinancialHelper::saveCoefficient(1.00);
    }

    public function testApplyCoefficientWithSessionCache()
    {
        // Reset session cache and verify coefficient loaded from DB
        FinancialHelper::resetCache();
        $coefficient = FinancialHelper::getCoefficient();
        $this->assertNotNull($coefficient);
    }
}
