<?php
/*------------------------------------------------------------------------
# Simple Meta - A simple module to include meta data in any page.
# ------------------------------------------------------------------------
# author    Christopher Mavros - Mavxr.com
# copyright Copyright (C) 2008 Mavxr.com. All Rights Reserved.
# @license - http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
# Website: https://mavxr.com
# Technical Support:  Forum - https://mavxr.com/contact
-------------------------------------------------------------------------*/
\defined( '_JEXEC' ) or die( 'Restricted access' );

use \Joomla\CMS\Factory;

if (trim($params->get('meta_tags', '')) != '') {
  $document = Factory::getApplication()->getDocument();
  $document->addCustomTag(trim($params->get('meta_tags', '')));
}
