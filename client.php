<?php
class client extends humain{
    public $name;
	private $cardeNumber;

	public function __construct($iq, $curiosity, $humour,$name, $cardeNumber) {
    parent::__construct($iq, $curiosity, $humour);
	$this->name = $name;
	$this->cardeNumber =$cardeNumber;
	}
					
    public function command() {
		return "can i have the menu please ?";
		}
	public function getCardeNumber() {
    return $this->cardeNumber;
}
	    public function study() {
		return "i can study the menu";
		}

}	