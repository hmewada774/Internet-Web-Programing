const prompt = require('prompt-sync')();
const name = prompt('What is your name? ');
console.log(`Hello, ${name}!`);


// const prompt = require('prompt-sync')();
// let arr1 = new Array(10);
// for(let i = 0; i<5; i++){
//     let s = prompt ('enter array element');
//     arr1[i] = s;
// }

// console.log(arr1);


// const prompt = require('prompt-sync')();
// let arr1 =[];
// for(let i = 0; i<3; i++){
//     arr1[i] = [];
//     for(let j = 0; j<3; j++){
//         let s = Number(prompt('enter array elements  '));
//         arr1[i][j] = s;
//     }
// }
// console.log(arr1);


//exploar include , has methods 

// include used only in normal array wher has method used in set array 
// normal arrray contains duplicate values also while set contain unique value 


// const fruits = ['apple', 'banana', 'apple']; // Duplicates allowed

// console.log(fruits.includes('banana')); // true
// console.log(fruits.includes('grape'));  // false


// const fruitSet = new Set(['apple', 'banana', 'apple']); 
// // The Set automatically removes the second 'apple'

// console.log(fruitSet.has('banana')); // true
// console.log(fruitSet.size);          // 2 (only unique items kept)



// function greet(){
//     return "hello!";
// }
// console.log(greet());

//  function greet(name = "GUEST"){
//      console.log("Hello, "+ name);
//  }

//greet();
// greet("Aman");

// function greet(){
    
// }


 