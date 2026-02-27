hs.graphicsDir = './assets/highslide/graphics/';
hs.outlineType = 'rounded-white';
hs.wrapperClassName = 'no-footer no-move';
hs.allowSizeReduction = false;
hs.showCredits = false;
hs.preserveContent = false;
hs.align = 'center';

hs.addEventListener(window, "load", function() {
    hs.htmlExpand(null, {
        src: '../../interlap/sistema/index.php?acc=vListadoCotizaciones',
        objectType: 'iframe',
        minWidth: 1397,   
        objectHeight: 550
    });
});