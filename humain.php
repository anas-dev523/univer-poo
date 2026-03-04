<?php
class humain{
    public $iq;
	public $curiosity;
	public $humour;

	public function __construct($iq, $curiosity, $humour) {
	$this->iq = $iq;
	$this->curiosity = $curiosity;
    $this->humour = $humour;
	}
					
    public function study() {
		return "i can study very well";
		}
    public function curiosity() {
		return "i'm curious about history";
	}
		}
	