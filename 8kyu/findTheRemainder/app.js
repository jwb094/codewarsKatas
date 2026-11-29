function remainder(a, b){
  // Divide the larger argument by the smaller argument and return the remainder
    let largest = 0;
  (a > b ) ? largest = a : largest = b ;
  (largest === a) ? smallest = b : smallest = a ;
  return ((a === 1 || a === 0) && (b === 1 || b === 0)) ? NaN : largest % smallest;
}