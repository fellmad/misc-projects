<?php

class DiscoverPrinterInput
{
    public $includeActions; // boolean
    public $any; // <anyXML>
}

class DiscoverPrinterOutput
{
    public $action; // ActionInfo
    public $option; // Option
    public $serialization; // Serialization
    public $version; // Version
    public $manufacturer; // string
    public $model; // string
    public $agencyModel; // string
    public $any; // <anyXML>
}

class DiscoverPrinter
{
    public $DiscoverPrinterInput; // DiscoverPrinterInput
}

class DiscoverPrinterResponse
{
    public $output; // DiscoverPrinterOutput
}

/**
 * DPCL class
 *
 * Web services for the printer PDL "application/vnd.dpcl.wsdl+xml".
 *
 * @author    {author}
 * @copyright {copyright}
 * @package   {package}
 */
class DPCL extends SoapClient
{
    private static $classmap = array(
        'DiscoverPrinterInput' => 'DiscoverPrinterInput',
        'DiscoverPrinterOutput' => 'DiscoverPrinterOutput',
        'DiscoverPrinter' => 'DiscoverPrinter',
        'DiscoverPrinterResponse' => 'DiscoverPrinterResponse',
    );

    public function DPCL($wsdl = "e:/php/soap/dpcl.wsdl", $options = array())
    {
        foreach (self::$classmap as $key => $value) {
            if (!isset($options['classmap'][$key])) {
                $options['classmap'][$key] = $value;
            }
        }
        parent::__construct($wsdl, $options);
    }

    /**
     * Service definition of function DPCL__DiscoverPrinter
     *
     * @param DiscoverPrinter $parameters
     * @return DiscoverPrinterResponse
     */
    public function DiscoverPrinter(DiscoverPrinter $parameters)
    {
        return $this->__soapCall(
            'DiscoverPrinter',
            array($parameters),
            array(
                 'uri' => 'urn:dpcl:wsdl:2010-01-19',
                 'soapaction' => ''
            )
        );
    }
}

?>
