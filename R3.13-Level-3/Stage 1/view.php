<?php
// utility function for renderAmiibo function (see below)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

function curlyBraces($tag)
{
    return "{{".$tag."}}";
}

/*  function renderAmiibo
    $amiibo: an Amiibo object (see model.php)
    returned value: a string which is the template-card-amiibo.html.inc formated using $amiibo
*/
function renderAmiibo($amiibo)
{
    $template = file_get_contents("./templates/template-card-amiibo.html.inc");
    $search = ["{{title}}", "{{subtitle}}", "{{description}}", "{{price}}", "{{image}}"];
    $replace = [$amiibo->getName(), $amiibo->getCompatibility(), $amiibo->getDescription(), $amiibo->getPrice(), $amiibo->getImage()];
    return str_replace( $search, $replace, $template);
}

/*  function renderTshirt
    $tshirt: a Tshirt object (see model.php)
    returned value: a string which is the template-card-tshirt.html.inc formated using $tshirt
*/
function renderTshirt($tshirt)
{
    $template = file_get_contents("./templates/template-card-tshirt.html.inc");
    $search = ["{{title}}", "{{description}}", "{{sizes}}", "{{price}}", "{{image}}"];
    $replace = [$tshirt->getName(), $tshirt->getDescription(), implode(" - ", $tshirt->getSizes()), $tshirt->getPrice(), $tshirt->getImage()];
    return str_replace( $search, $replace, $template);   
}

function renderProduct($product)
{
    if ($product instanceof Amiibo) {
        $template = file_get_contents("./templates/template-card-amiibo.html.inc");
        $search = ["{{title}}", "{{subtitle}}", "{{description}}", "{{price}}", "{{image}}"];
        $replace = [
            $product->getName(),
            $product->getCompatibility(),
            $product->getDescription(),
            $product->getPrice(),
            $product->getImage()
        ];
    }
    elseif ($product instanceof Tshirt) {
        $template = file_get_contents("./templates/template-card-tshirt.html.inc");
        $search = ["{{title}}", "{{description}}", "{{sizes}}", "{{price}}", "{{image}}"];
        $replace = [
            $product->getName(),
            $product->getDescription(),
            implode(" - ", $product->getSizes()),
            $product->getPrice(),
            $product->getImage()
        ];
    }

    return str_replace($search, $replace, $template);
}
