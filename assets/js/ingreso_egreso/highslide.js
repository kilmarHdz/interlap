hs.graphicsDir = './assets/highslide/graphics/';
hs.outlineType = 'rounded-white';
hs.wrapperClassName = 'no-footer no-move';
hs.allowSizeReduction = false;
hs.showCredits = false;
hs.preserveContent = false;
hs.align = 'center';
hs.lang = {closeText: 'CERRAR',loadingText: 'Cargando...'};

hs.Expander.prototype.onAfterClose = function() {
   location.reload();
};