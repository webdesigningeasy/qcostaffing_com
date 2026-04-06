<?php
/*
* $Header: /PHPMVC/phpmvc-base/WEB-INF/lib/digester/test/DigesterTestSuite.php,v 1.2 2003/10/03 05:16:56 who Exp $
* $Revision: 1.2 $
* $Date: 2003/10/03 05:16:56 $
*
* ====================================================================
*
* License:	GNU Lesser General Public License (LGPL)
*
* Copyright (c) 2002, 2003 John C.Wildenauer.  All rights reserved.
*
* This file is part of the php.MVC Web applications framework
*
* This library is free software; you can redistribute it and/or
* modify it under the terms of the GNU Lesser General Public
* License as published by the Free Software Foundation; either
* version 2.1 of the License, or (at your option) any later version.

* This library is distributed in the hope that it will be useful,
* but WITHOUT ANY WARRANTY; without even the implied warranty of
* MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the GNU
* Lesser General Public License for more details.

* You should have received a copy of the GNU Lesser General Public
* License along with this library; if not, write to the Free Software
* Foundation, Inc., 59 Temple Place, Suite 330, Boston, MA  02111-1307  USA
*/


/**
* Main test suite for the Digester utility
*/


include_once 'phpunit.php';
include_once 'BeanPropertySetterRuleTestCase.php';
include_once 'DigesterTestCase.php';
include_once 'RuleTestCase.php';
include_once 'RulesBaseTestCase.php';


$suite1 = new TestSuite( 'BeanPropertySetterRuleTestCase' );
$suite2 = new TestSuite( 'DigesterTestCase' );
$suite3 = new TestSuite( 'RuleTestCase' );
$suite4 = new TestSuite( 'RulesBaseTestCase' );


$suite = new TestSuite();
$suite->addTest( $suite1 );
$suite->addTest( $suite2 );
$suite->addTest( $suite3 );
$suite->addTest( $suite4 );


echo '<STYLE TYPE="text/css">';
include ("stylesheet.css");
echo ' </STYLE>';
$result = new PrettyTestResult;
$suite->run($result);
$result->report();	// Dump the array


?>