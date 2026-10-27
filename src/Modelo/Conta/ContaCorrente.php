

    <?php       

    class ContaCorrente extends Conta
    {
        protected function percentualTarifa(): float
        {
            return 0.05;    
        }
    }