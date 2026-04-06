<?php

class GlobalPaths {

	/**
	* Return an array of global paths
	*
	* @public
	* @returns array
	*/
	function getGlobalPaths() {

		// Setup the main phpmvc application include() directories here
		// Note: could be placed in a n xml config file later !!

		$appDirs = array();

		//manager classes start
        $appDirs[] = 'WEB-INF';
		$appDirs[] = 'WEB-INF/classes';		
		$appDirs[] = 'WEB-INF/classes/qco/action';
		$appDirs[] = 'WEB-INF/classes/qco/service';
		$appDirs[] = 'WEB-INF/classes/qco/dto';
		$appDirs[] = 'WEB-INF/classes/qco/util';
		$appDirs[] = 'WEB-INF/classes/qco/form';

		//phpmvc classes start

		$appDirs[] = '';
		$appDirs[] = 'WEB-INF/lib/collections';
		$appDirs[] = 'WEB-INF/lib/database';
		$appDirs[] = 'WEB-INF/lib/digester';
		$appDirs[] = 'WEB-INF/lib/logging';
		$appDirs[] = 'WEB-INF/lib/pear';
		$appDirs[] = 'WEB-INF/lib/pdf';
		$appDirs[] = 'WEB-INF/lib/pdf/fonts';
		$appDirs[] = 'WEB-INF/lib/pear/DB';
		$appDirs[] = 'WEB-INF/lib/pear/MDB2';
		$appDirs[] = 'WEB-INF/lib/pear/MDB2/Driver';
		$appDirs[] = 'WEB-INF/lib/pear/MDB2/Tools';
		$appDirs[] = 'WEB-INF/lib/pear/MDB2/Wrapper';
		$appDirs[] = 'WEB-INF/lib/pear/MDB2/Driver/Datatype';
		$appDirs[] = 'WEB-INF/lib/pear/MDB2/Driver/Manager';
		$appDirs[] = 'WEB-INF/lib/pear/MDB2/Driver/Native';
		$appDirs[] = 'WEB-INF/lib/pear/MDB2/Driver/Reverse';
		$appDirs[] = 'WEB-INF/lib/pear/MDB2/XML';
		$appDirs[] = 'WEB-INF/lib/xpath';
		$appDirs[] = 'WEB-INF/lib/phplib';
		$appDirs[] = 'WEB-INF/lib/smarty';
		$appDirs[] = 'WEB-INF/lib/utils';
		$appDirs[] = 'WEB-INF/lib/validator';
		$appDirs[] = 'WEB-INF/classes/phpmvc/action';
		$appDirs[] = 'WEB-INF/classes/phpmvc/actions';
		$appDirs[] = 'WEB-INF/classes/phpmvc/appserver';
		$appDirs[] = 'WEB-INF/classes/phpmvc/config';
		$appDirs[] = 'WEB-INF/classes/phpmvc/connector';
		$appDirs[] = 'WEB-INF/classes/phpmvc/dbcp';
		$appDirs[] = 'WEB-INF/classes/phpmvc/plugins';
		$appDirs[] = 'WEB-INF/classes/phpmvc/upload';
		$appDirs[] = 'WEB-INF/classes/phpmvc/utils';

		return $appDirs;
	}
}
?>