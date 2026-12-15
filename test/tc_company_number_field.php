<?php
class TcCompanyNumberField extends TcBase {

	function test(){
		$this->field = new CompanyNumberField(array());

		$this->assertValid("1234567");
		$this->assertValid("12345678");
		$this->assertValid("123456789");
		$this->assertValid("123456789");

		$err = $this->assertInvalid("XYZ");
		$this->assertEquals("Please enter a valid company registration number",$err);

		// CZ

		$value = $this->assertValid("12345678");
		$this->assertValid("12345678",$value);
		$this->assertTrue($this->field->is_valid_for("CZ",$value,$err));
		$this->assertEquals("12345678",$value);

		$value = $this->assertValid("123456");
		$this->assertValid("123456",$value);
		$this->assertTrue($this->field->is_valid_for("CZ",$value,$err));
		$this->assertEquals("00123456",$value);

		$value = $this->assertValid("123456789");
		$this->assertValid("123456789",$value);
		$this->assertFalse($this->field->is_valid_for("CZ",$value,$err));
		$this->assertValid("12345689",$value);
		$this->assertEquals("Enter the company number as eight digits",$err);

		// LV

		$value = $this->assertValid("LV 12345678901");
		$this->assertEquals("LV 12345678901",$value);
		$this->assertTrue($this->field->is_valid_for("LV",$value,$err));
		$this->assertEquals("LV12345678901",$value);

		$value = $this->assertValid("lv 23456789012");
		$this->assertEquals("LV 23456789012",$value);
		$this->assertTrue($this->field->is_valid_for("LV",$value,$err));
		$this->assertEquals("LV23456789012",$value);

		$value = $this->assertValid("12345678");
		$this->assertEquals("12345678",$value);
		$this->assertFalse($this->field->is_valid_for("LV",$value,$err));
		$this->assertEquals("12345678",$value);
		$this->assertEquals("Enter the company number as eleven digits, optionally prefixed with LV",$err);

		// LV without the optional "LV" prefix (the actual Register of Enterprises number)

		$value = $this->assertValid("34567890123");
		$this->assertEquals("34567890123",$value);
		$this->assertTrue($this->field->is_valid_for("LV",$value,$err));
		$this->assertEquals("34567890123",$value);

		// SI

		$value = $this->assertValid("1234565");
		$this->assertTrue($this->field->is_valid_for("SI",$value,$err));
		$this->assertEquals("1234565000",$value);

		$value = $this->assertValid("1234565000");
		$this->assertTrue($this->field->is_valid_for("SI",$value,$err));
		$this->assertEquals("1234565000",$value);

		// IT

		$value = $this->assertValid("12345678901");
		$this->assertTrue($this->field->is_valid_for("IT",$value,$err));
		$this->assertEquals("12345678901",$value);

		// newly added countries

		$this->field = new CompanyNumberField(array());

		$value = $this->assertValid("HRB 123456");
		$this->assertTrue($this->field->is_valid_for("DE",$value,$err));
		$this->assertEquals("HRB123456",$value);

		$value = $this->assertValid("hra 1234");
		$this->assertEquals("HRA 1234",$value);
		$this->assertTrue($this->field->is_valid_for("DE",$value,$err));
		$this->assertEquals("HRA1234",$value);

		$value = $this->assertValid("FN 123456a");
		$this->assertEquals("FN 123456A",$value);
		$this->assertTrue($this->field->is_valid_for("AT",$value,$err));
		$this->assertEquals("FN123456A",$value);

		$value = $this->assertValid("0123456789");
		$this->assertTrue($this->field->is_valid_for("BE",$value,$err));
		$this->assertEquals("0123456789",$value);

		$value = $this->assertValid("123456789");
		$this->assertTrue($this->field->is_valid_for("FR",$value,$err));

		$value = $this->assertValid("12345678");
		$this->assertTrue($this->field->is_valid_for("NL",$value,$err));

		$value = $this->assertValid("123456789");
		$this->assertTrue($this->field->is_valid_for("BG",$value,$err));

		$value = $this->assertValid("1234567890123");
		$this->assertTrue($this->field->is_valid_for("BG",$value,$err));

		$value = $this->assertValid("1234567-8");
		$this->assertTrue($this->field->is_valid_for("FI",$value,$err));

		$value = $this->assertValid("123456-7890");
		$this->assertTrue($this->field->is_valid_for("SE",$value,$err));
		$this->assertEquals("1234567890",$value);

		$value = $this->assertValid("1234567890");
		$this->assertTrue($this->field->is_valid_for("SE",$value,$err));
		$this->assertEquals("1234567890",$value);

		$value = $this->assertValid("123456789");
		$this->assertTrue($this->field->is_valid_for("PT",$value,$err));

		$value = $this->assertValid("A12345678");
		$this->assertTrue($this->field->is_valid_for("ES",$value,$err));

		$value = $this->assertValid("12345678");
		$this->assertTrue($this->field->is_valid_for("DK",$value,$err));

		$value = $this->assertValid("123456789");
		$this->assertTrue($this->field->is_valid_for("GR",$value,$err));

		// CompanyNumberField configured for one specific country

		$this->field = new CompanyNumberField(array("country" => "CZ"));

		$value = $this->assertValid("12345678");
		$this->assertValid("12345678",$value);

		$value = $this->assertValid("123456");
		$this->assertValid("00123456",$value);

		$err = $this->assertInvalid("123456789");
		$this->assertEquals("Enter the company number as eight digits",$err);
	}
}
