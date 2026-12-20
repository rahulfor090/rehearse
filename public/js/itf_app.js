var itfmirrors = angular
.module('itfmirrors', [], function($interpolateProvider) {
	$interpolateProvider.startSymbol('<%');
	$interpolateProvider.endSymbol('%>');
})
.filter('itfHtml', ['$sce', function($sce){
  return function(val) {
    return $sce.trustAsHtml(val);
  };
}])
.filter('itfnumbers', function () {
    return function(text) {
    	if(text==null || text==undefined)
    		text=0;
        return parseInt(text);
    }
})
.filter('itfdates', function () {
    return function(text) {
        return new Date(text).getTime();
    }
});
