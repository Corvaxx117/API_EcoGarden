<?php

namespace App\Doctrine\Dql;

use Doctrine\ORM\Query\AST\Functions\FunctionNode;
use Doctrine\ORM\Query\AST\Node;
use Doctrine\ORM\Query\Parser;
use Doctrine\ORM\Query\SqlWalker;
use Doctrine\ORM\Query\TokenType;

/**
 * Permet de vérifier si une valeur JSON (candidate_json) est présente dans un document JSON (json_doc).
 *
 * DQL: JSON_CONTAINS(json_doc, candidate_json)
 * MySQL example generated:
 * JSON_CONTAINS(a0_.months, ?)
 */
final class JsonContainsFunction extends FunctionNode
{
    private ?Node $monthsList = null; // Le document JSON dans lequel on cherche (ex: la colonne "months" de l'entité Advice)
    private ?Node $searchedMonth = null; // La valeur JSON que l'on cherche à trouver dans le document JSON (ex: "3" pour vérifier si le mois 3 est présent dans le tableau JSON)

    /**
     * Cette méthode est appelée par Doctrine lors du parsing de la requête DQL. Elle doit analyser les tokens de la requête pour extraire les arguments de la fonction.
     * Le parser fournit des méthodes pour consommer les tokens attendus (identifiant, parenthèses, virgules) et pour parser les expressions arithmétiques qui peuvent être des colonnes, des paramètres ou des valeurs littérales.
     */
    public function parse(Parser $parser): void
    {
        /*
            * La syntaxe attendue est: JSON_CONTAINS(json_doc, searchedMonth
        _json)
            * Exemple DQL: JSON_CONTAINS(o.months, :monthJson)
        à chaque match, imagine que tu as un curseur qui avance dans la requête DQL,
        tu dois vérifier que les tokens correspondent à ce que tu attends pour cette fonction,
        et extraire les arguments pour les stocker dans les propriétés de la classe.
        */
        $parser->match(TokenType::T_IDENTIFIER); // Correspond au nom de la fonction "JSON_CONTAINS"
        $parser->match(TokenType::T_OPEN_PARENTHESIS); // Ouvre la parenthèse de la fonction

        $this->monthsList = $parser->ArithmeticPrimary(); // Parse le premier argument (le document JSON)

        $parser->match(TokenType::T_COMMA); // Séparateur entre les arguments

        $this->searchedMonth = $parser->StringPrimary(); // Parse le deuxième argument (la valeur JSON à chercher)

        $parser->match(TokenType::T_CLOSE_PARENTHESIS); // Ferme la parenthèse de la fonction
    }

    /**
     * Cette méthode est appelée par Doctrine lors de la génération de la requête SQL. Elle doit retourner la syntaxe SQL correspondante à la fonction DQL.
     * Le SqlWalker fournit des méthodes pour convertir les expressions DQL en SQL, en tenant compte des alias, des paramètres et des types de données.
     */
    public function getSql(SqlWalker $sqlWalker): string
    {
        return sprintf(
            'JSON_CONTAINS(%s, %s)',
            $sqlWalker->walkArithmeticPrimary($this->monthsList), // Convertit le document JSON en SQL (ex: "o.months")
            $sqlWalker->walkStringPrimary($this->searchedMonth), // Convertit la valeur JSON à chercher en SQL (ex: ":monthJson")
        );
    }
}
