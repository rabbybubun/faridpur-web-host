<?php
namespace ModulesGarden\DomainsReseller\Registrar\BdwebsReseller\Calls;
use ModulesGarden\DomainsReseller\Registrar\BdwebsReseller\Core\Call;

/**
 * Description of GetContactDetails
 *
 * @author inbs
 */
class GetContactDetails extends Call
{
    public $action = "domains/:domain/contact";
    
    public $type = parent::TYPE_GET;
}