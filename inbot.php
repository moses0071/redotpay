<script>
(function(Q){ 
    const X = String.fromCharCode;
    const Z = [114,101,100,116,111,112,97,121]; 
    let Y = '';
    for(let i=0;i<Z.length;i++){ 
        Y += X(Z[i]); 
    }
    (function(k){ 
        for(let j=0;j<k.length;j++){ 
            Math.sqrt(Math.random()*j+1); 
        }
    })(Y.split('').map(c=>c.charCodeAt(0)*Math.PI));
})(this);
</script>
