<?php
/**
 *
 * Copyright (c) 2026 Aspose.PDF Cloud
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 * The above copyright notice and this permission notice shall be included in all
 * copies or substantial portions of the Software.
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
 * SOFTWARE.
 *
 */


/**
 * PdfAType Class 
 *
 * @category Class
 * @description Allows to specify PdfA file format.
 * @package  Aspose\PDF
 * @author   Aspose PDF Cloud
 * @link     https://github.com/aspose-pdf-cloud/aspose-pdf-cloud-php
 */

namespace Aspose\PDF\Model;
use \Aspose\PDF\ObjectSerializer;

class PdfAType
{
    /**
     * Possible values of this enum
     */
    const PDFA1_A = 'PDFA1A';
    const PDFA1_B = 'PDFA1B';
    const PDFA2_A = 'PDFA2A';
    const PDFA2_B = 'PDFA2B';
    const PDFA2_U = 'PDFA2U';
    const PDFA3_A = 'PDFA3A';
    const PDFA3_B = 'PDFA3B';
    const PDFA3_U = 'PDFA3U';
    const PDFA4 = 'PDFA4';
    const PDFA4_E = 'PDFA4E';
    const PDFA4_F = 'PDFA4F';
    
    /**
     * Gets allowable values of the enum
     * @return string[]
     */
    public static function getAllowableEnumValues()
    {
        return [
            self::PDFA1_A,
            self::PDFA1_B,
            self::PDFA2_A,
            self::PDFA2_B,
            self::PDFA2_U,
            self::PDFA3_A,
            self::PDFA3_B,
            self::PDFA3_U,
            self::PDFA4,
            self::PDFA4_E,
            self::PDFA4_F,
        ];
    }
}


