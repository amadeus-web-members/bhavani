<?php
contentBox('page', 'container mt-5');
echo returnLine('## Books by %nodeName%

') 
	. linkBuilder::factory('See SG2', nodeValue() . '/books/sankhya-gyan-ii', linkBuilder::innerLink)
	. getLink('&nbsp; TODO: Writer Theme', bootstrapAndUX::toButtons('https://canvastemplate.com/demo-writer.htmlBTNTODO'));
contentBox('end');
