<?php

class ExporthelperClass
{
    // Whitelist of fields to export/print
    private $printFields;
    
    public function __construct($printFields)
    {
        $this->printFields= $printFields;
    }

    /**
     * Value of a field of a data row as trimmed string, '' when the field is missing or NULL
     *
     * @param  object $dataRow   Row from fetch_object()
     * @param  string $fieldName Field name
     * @return string
     */
    private static function fieldValue($dataRow, $fieldName)
    {
        $fieldName= trim($fieldName);
        if ($fieldName === '' || !isset($dataRow->$fieldName)) {
            return '';
        }
        return trim((string) $dataRow->$fieldName);
    }
    
    public function processHeader($headerFields)
    {
        if (isset($this->printFields))
        {
            $retVal= array();
                
            foreach ($this->printFields as $pField)
            {
                if (strpos($pField, ":"))
                {
                    $labelName= trim(substr($pField, strpos($pField, ":")+1));
                    array_push($retVal, $labelName);
                }
                else
                {
                    array_push($retVal, $pField);
                }
            }
        }
        else
        {
            $retVal= array();
                
            foreach ($headerFields as $key => $value)
            {
                array_push($retVal, $key);
            }
        }

        return $retVal;
    }
    
    public function processDataRow($dataRow)
    {
        if (isset($this->printFields))
        {
            $retVal= array();
                
            foreach ($this->printFields as $pField)
            {
                if (strpos($pField, ":"))
                {
                    $fieldList= substr($pField, 0, strpos($pField, ":"));
                    if (strpos($fieldList, "+"))
                    {
                        $parts= explode("+", $fieldList);
                        $myVal= "";
                        foreach( $parts as $p)
                        {
                            $newVal= self::fieldValue($dataRow, $p);
                            if (strlen($newVal) > 0)
                            {
                                if (strlen($myVal) > 0)
                                {
                                    $myVal.= " ". $newVal;
                                }
                                else
                                {
                                    $myVal= $newVal;
                                }
                            }
                        }
                        $myVal= trim($myVal);
                        if (strlen($myVal) > 0)
                        {
                            array_push($retVal, $myVal);
                        }
                    }
                    else
                    {
                        $myVal= self::fieldValue($dataRow, $fieldList);
                        if (strlen($myVal) > 0)
                        {
                            array_push($retVal, $myVal);
                        }
                    }
                }
                else
                {
                    $myVal= self::fieldValue($dataRow, $pField);
                    if (strlen($myVal) > 0)
                    {
                        array_push($retVal, $myVal);
                    }
                }
            }
        }
        else
        {
            $retVal= array();
                
            foreach ($dataRow as $key => $value)
            {
                array_push($retVal, $value);
            }
        }
        return $retVal;
    }
}

?>