<?php
/**
 *
 * Usage
 *
 *	$field = new CompanyNumberField([]);
 *	// after form cleaning, a complementary method is_valid_for() can be called for a specific country...
 *	$field->is_valid_for("SK"); // or
 *	$field->is_valid_for("SK",$company_number); // or
 *	$field->is_valid_for("SK",$company_number,$err);
 *
 *	$field = new CompanyNumberField(["country" => "CZ"]); // accepts company numbers of the one country only
 */
class CompanyNumberField extends RegexField {

	static $Patterns;
	static $OutputFilters;

	var $country;
	var $format_hints;
	var $cleaned_value;

	function __construct($options = array()){
		$options += array(
			"country" => null, // e.g. "CZ"
			"null_empty_output" => true,
			"error_messages" => array(
				"invalid" => _("Please enter a valid company registration number"),
			),
			"format_hints" => array(
				"CZ" => _("Enter the company number as eight digits"),
				"SK" => _("Enter the company number as eight digits"),
				"SI" => _("Enter the company number as seven digits, or ten digits including the unit suffix"),
				"PL" => _("Enter the company number as nine digits"),
				"LT" => _("Enter the company number as nine digits"),
				"LV" => sprintf(_("Enter the company number as eleven digits, optionally prefixed with %s"),"LV"),
				"IT" => _("Enter the company number as eleven digits"),
				"HU" => _("Enter the company number as eight digits"),
				"DE" => sprintf(_("Enter the company number in the format %s or %s"),"HRB 123456","HRA 123456"),
				"AT" => sprintf(_("Enter the company number in the format %s"),"FN 123456a"),
				"BE" => _("Enter the company number as ten digits"),
				"FR" => sprintf(_("Enter the company number as nine digits (%s)"),"SIREN"),
				"NL" => sprintf(_("Enter the company number as eight digits (%s)"),"KvK number"),
				"BG" => _("Enter the company number as nine or thirteen digits"),
				"FI" => sprintf(_("Enter the company number in the format %s"),"1234567-8"),
				"SE" => sprintf(_("Enter the company number as ten digits, e.g. %s"),"123456-7890"),
				"PT" => _("Enter the company number as nine digits"),
				"ES" => _("Enter the company number as one letter, seven digits and a final check character"),
				"DK" => sprintf(_("Enter the company number as eight digits (%s)"),"CVR number"),
				"GR" => _("Enter the company number as nine digits"),
			),
		);

		$this->country = $options["country"];
		$this->format_hints = $options["format_hints"];

		$_patterns = array();
		foreach(self::$Patterns as $key => $pattern){
			$_patterns[] = "(?<$key>$pattern)";
		}
		parent::__construct("/^(".join("|",$_patterns).")$/",$options);
	}

	function clean($value){
		$value = (string)$value;
		$value = trim($value);
		$value = strtoupper($value);
		$value = preg_replace('/\s+/',' ',$value);

		list($err,$value) = parent::clean($value);
		if(!$value || !is_null($err)){
			return array($err,$value);
		}
		if($this->country && !$this->is_valid_for($this->country,$value,$err)){
			$value = null;
		}
		$this->cleaned_value = $value;
		return array($err,$value);
	}

	/**
	 *
	 *	$fied->is_valid_for("CZ"); // true or false
	 *
	 *	// automatic value filtering is considered
	 *	$company_number = "12345";
	 *	$fied->is_valid_for("CZ",$company_number); // true
	 *	echo $company_number; // "123 45"
	 *
	 * Typical usage in a controller
	 *
	 *	if($this->request->post() && ($d = $this->form->validate($this->params))){
	 *		if(!$this->form->fields["company_number"]->is_valid_for($d["country"],$d["company_number"],$err_msg)){
	 *			$this->set_error("company_number",$err_msg);
	 *			return;
	 *		}
	 *		$user = User::CreateNewRecord($d);
	 *		// ...
	 *	}
	 */
	function is_valid_for($country,&$company_number = null,&$err_message = null){
		$format_hints = $this->format_hints;

		if(is_null($company_number)){
			$company_number = $this->cleaned_value;
		}

		$err_message = null;

		if(isset(self::$Patterns[$country])){
			$patern = self::$Patterns[$country];

			if(!preg_match("/^$patern$/",$company_number)){
				// trying to check the code again but without white spaces
				$_company_number = preg_replace('/\s*/','',$company_number);
				if($_company_number!==$company_number && ($this->is_valid_for($country,$_company_number,$err_message))){
					$company_number = $_company_number;
				}else{
					$err_message = isset($format_hints[$country]) ? $format_hints[$country] : $this->messages["invalid"];
					return false;
				}
			}
		}else{
			trigger_error("CompanyNumberField: matching pattern missing for $country");
		}

		if(isset(self::$OutputFilters[$country])){
			$pattern = '/' . self::$Patterns[$country] . '/';
			$replace = self::$OutputFilters[$country];
			if(is_callable($replace)) {
				preg_match($pattern, $company_number, $matches);
				$company_number = $replace($matches);
			} else {
				$company_number = preg_replace($pattern,$replace,$company_number);
			}
		}

		return true;
	}
}

// https://cs.wikipedia.org/wiki/Identifika%C4%8Dn%C3%AD_%C4%8D%C3%ADslo_osoby
CompanyNumberField::$Patterns = array(
	"CZ" => '(\d{6,8})',
	"SK" => '\d{8}',
	"SI" => '(\d{10}|\d{7})',
	"PL" => '\d{9}',
	"LT" => '\d{9}',
	"LV" => '(LV)?\s*(\d{11})',
	"IT" => '\d{11}',
	"HU" => '\d{8}',
	"DE" => '(HRA|HRB)\s*(\d{1,6})',
	"AT" => '(FN)\s*(\d{1,6})\s*([A-Z])',
	"BE" => '\d{10}',
	"FR" => '\d{9}',
	"NL" => '\d{8}',
	"BG" => '(\d{13}|\d{9})',
	"FI" => '\d{7}-\d',
	"SE" => '\d{6}-?\d{4}',
	"PT" => '\d{9}',
	"ES" => '[A-Z]\d{7}[A-Z0-9]',
	"DK" => '\d{8}',
	"GR" => '\d{9}',
);

CompanyNumberField::$OutputFilters = array(
	"CZ" => function($matches){
		return str_repeat("0",8-strlen($matches[1])).$matches[1]; // "123456" -> "00123456"
	},
	"LV" => function($matches){
		return $matches[1].$matches[2]; // "LV 12345678901" -> "LV12345678901"; "12345678901" -> "12345678901"
	},
	"SI" => function($matches){
		return strlen($matches[0])===7 ? $matches[0]."000" : $matches[0]; // "1234565" -> "1234565000"
	},
	"DE" => function($matches){
		return $matches[1].$matches[2]; // "HRB 123456" -> "HRB123456"
	},
	"AT" => function($matches){
		return $matches[1].$matches[2].$matches[3]; // "FN 123456 A" -> "FN123456A"
	},
	"SE" => function($matches){
		return str_replace("-","",$matches[0]); // "123456-7890" -> "1234567890"
	},
);
