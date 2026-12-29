<?php namespace ProcessWire;

use ITRechtKanzlei\LegalText\Sdk\LTIAccountListResult;
use ITRechtKanzlei\LegalText\Sdk\LTIHandler;
use ITRechtKanzlei\LegalText\Sdk\LTIPushData;
use ITRechtKanzlei\LegalText\Sdk\LTIPushResult;

/**
 * Verbindet das SDK der IT-Recht Kanzlei mit dem Modul. Das SDK hat Anfrage, Anmeldung und HTML schon geprüft,
 * wenn handleActionPush() aufgerufen wird.
 */
class ItrkServiceHandler extends LTIHandler
{
    private $module;

    public function __construct(ItrkService $module)
    {
        $this->module = $module;
    }

    public function isTokenValid(string $token): bool
    {
        $eigener = (string) $this->module->token;
        return $eigener !== '' && hash_equals($eigener, $token);
    }

    /** Eine Website ohne Verkaufskanäle meldet genau ein Konto mit der Nummer 0 */
    public function handleActionGetAccountList(): LTIAccountListResult
    {
        return (new LTIAccountListResult())->addAccount('0', '');
    }

    public function handleActionPush(LTIPushData $data): LTIPushResult
    {
        return new LTIPushResult($this->module->uebernehmen($data));
    }
}
