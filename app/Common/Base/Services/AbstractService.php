<?php

namespace App\Common\Base\Services;
use Symfony\Component\Console\Output\ConsoleOutput;

abstract class AbstractService
{
    //abstract public function process();



    //function info(string $text) {
    //    $output = new \Symfony\Component\Console\Output\ConsoleOutput();
    //    $output->writeln("<info>$text</info>");
    //}  


    /**
     * Write a string as standard output.
     *
     * @param  string  $string
     * @param  'info'|'comment'|'question'|'error'|'warn'|'alert'|null  $style
     * @return void
     */
    public function line($string, $style = null)
    {
        $styled = $style ? "<$style>$string</$style>" : $string;

        $output = new ConsoleOutput();

        $output->writeln($styled);
    }

    /**
     * Write a string as information output.
     *
     * @param  string  $string
     * @return void
     */
    public function info($string)
    {
        $this->line($string, 'info');
    }

    /**
     * Write a string as comment output.
     *
     * @param  string  $string
     * @return void
     */
    public function comment($string)
    {
        $this->line($string, 'comment');
    }




  
}

