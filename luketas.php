<?php

        class Pokemon {
        
            private $nome;
            private $tipo;
            private $nivel;
            private $experiencia;
            private $vida;
            private $ataque;
            private $defesa;
            private $velocidade;

            
            public function __construct($nome, $tipo, $nivel, $experiencia, $vida, $ataque, $defesa, $velocidade) {
                $this->nome = $nome;
                $this->tipo = $tipo;
                $this->nivel = $nivel;
                $this->experiencia = $experiencia;
                $this->vida = $vida;
                $this->ataque = $ataque;
                $this->defesa = $defesa;
                $this->velocidade = $velocidade;
            }

        

            public function getNome() {
                return $this->nome;
            }

            public function setNome($nome) {
                $this->nome = $nome;
            }

            public function getTipo() {
                return $this->tipo;
            }

            public function setTipo($tipo) {
                $this->tipo = $tipo;
            }

            public function getNivel() {
                return $this->nivel;
            }

            public function setNivel($nivel) {
                $this->nivel = $nivel;
            }

            public function getExperiencia() {
                return $this->experiencia;
            }

            public function setExperiencia($experiencia) {
                $this->experiencia = $experiencia;
            }

            public function getVida() {
                return $this->vida;
            }

            public function setVida($vida) {
                $this->vida = $vida;
            }

            public function getAtaque() {
                return $this->ataque;
            }

            public function setAtaque($ataque) {
                $this->ataque = $ataque;
            }

            public function getDefesa() {
                return $this->defesa;
            }

            public function setDefesa($defesa) {
                $this->defesa = $defesa;
            }

            public function getVelocidade() {
                return $this->velocidade;
            }

            public function setVelocidade($velocidade) {
                $this->velocidade = $velocidade;
            }

            

            public function batalhar() {
                echo $this->nome . " entrou em batalha!\n";
            }

            public function ganharExperiencia($xp) {
                $this->experiencia += $xp;
                echo $this->nome . " ganhou $xp pontos de experiência!\n";
            }

            public function subirNivel() {
                $this->nivel++;
                $this->vida += 10;
                echo $this->nome . " subiu para o nível " . $this->nivel . "!\n";
            }

            public function mostrarDados() {
                echo "-----------------------------\n";
                echo "Nome: " . $this->nome . "\n";
                echo "Tipo: " . $this->tipo . "\n";
                echo "Nível: " . $this->nivel . "\n";
                echo "Experiência: " . $this->experiencia . "\n";
                echo "Vida: " . $this->vida . "\n";
                echo "Ataque: " . $this->ataque . "\n";
                echo "Defesa: " . $this->defesa . "\n";
                echo "Velocidade: " . $this->velocidade . "\n";
            }
        }


        $pokemon1 = new Pokemon("Pikachu", "Elétrico", 10, 200, 100, 55, 40, 90);


        $pokemon2 = new Pokemon("Charizard", "Fogo/Voador", 20, 500, 180, 84, 78, 100);


        $pokemon1->batalhar();
        $pokemon1->ganharExperiencia(50);
        $pokemon1->subirNivel();
        $pokemon1->mostrarDados();


        $pokemon1->setVida(120);
        echo "Nova vida do Pikachu: " . $pokemon1->getVida() . "\n";


        $pokemon2->batalhar();
        $pokemon2->ganharExperiencia(100);
        $pokemon2->subirNivel();
        $pokemon2->mostrarDados();


        $pokemon2->setAtaque(95);
        echo "Novo ataque do Charizard: " . $pokemon2->getAtaque() . "\n";

