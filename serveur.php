<?php
class serveur extends humain{
    public $name;
	private $waiternumber;

	public function __construct($iq, $curiosity, $humour,$name, $waiterNumber) {
    parent::__construct($iq, $curiosity, $humour);
	$this->name = $name;
	$this->waiterNumber =$waiterNumber;
	}
					
    public function takecommand() {
		return "Hello , what can i do for u today ?";
		}
        public function study() {
		return "i study the menu ";
		}
}	