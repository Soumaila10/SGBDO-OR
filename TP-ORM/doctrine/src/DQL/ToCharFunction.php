<?php

namespace App\DQL;

use Doctrine\ORM\Query\AST\Functions\FunctionNode;
use Doctrine\ORM\Query\TokenType;
use Doctrine\ORM\Query\Parser;
use Doctrine\ORM\Query\SqlWalker;

/**
 * TO_CHAR() DQL function for PostgreSQL.
 * Usage: TO_CHAR(l.loanDate, 'YYYY-MM')
 */
class ToCharFunction extends FunctionNode
{
    public $dateExpression = null;
    public $formatExpression = null;

    public function parse(Parser $parser): void
    {
        $parser->match(TokenType::T_IDENTIFIER);
        $parser->match(TokenType::T_OPEN_PARENTHESIS);
        $this->dateExpression = $parser->ArithmeticPrimary();
        $parser->match(TokenType::T_COMMA);
        $this->formatExpression = $parser->StringPrimary();
        $parser->match(TokenType::T_CLOSE_PARENTHESIS);
    }

    public function getSql(SqlWalker $sqlWalker): string
    {
        return 'to_char(' .
            $this->dateExpression->dispatch($sqlWalker) . ', ' .
            $this->formatExpression->dispatch($sqlWalker) .
        ')';
    }
}
