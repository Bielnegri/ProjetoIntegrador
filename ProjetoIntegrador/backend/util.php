<?php
    function cleanCampo($campo){
        $pattern = '/[^0-9a-zA-Z\-\.\/:_,@<>ÁáÃâÂãÉéÊêÍíÔôÓóÕõçÇ;\s]+?|--|\'|#|$|¨|%|"|\bdrop\b|\bdelet\b|\bhaving\b|\binsert\b|\bselect\b|\btruncate\b|\bupdate\b|xp_|\bshutdown\b|\b or \b|\b and \b/';
        $replacement = '';
        return preg_replace($pattern, $replacement, $campo);
    }
?>