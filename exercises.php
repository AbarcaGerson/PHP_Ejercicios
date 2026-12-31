<?php

// Lista de ejercicios. De aquí salen las pruebas, las tarjetas y la galería del README.
// El primer ejemplo de cada ejercicio es el que se dibuja en su tarjeta.

return [
    'Textos' => [
        'spinWords' => [
            'title' => 'Stop gninnipS My sdroW!',
            'summary' => 'Invierte las palabras de cinco letras o más.',
            'kyu' => 6,
            'kata' => '5264d2b162488dc400000001',
            'examples' => [
                [['Hey fellow warriors'], 'Hey wollef sroirraw'],
                [['This is a test'], 'This is a test'],
                [['This is another test'], 'This is rehtona test'],
            ],
        ],
        'CaesarCipher' => [
            'title' => 'Caesar Cipher Helper',
            'summary' => 'Cifra un texto moviendo cada letra varias posiciones en el alfabeto.',
            'kyu' => 5,
            'kata' => '526d42b6526963598d0004db',
            'examples' => [
                [['Codewars', 5], 'HTIJBFWX'],
                [['BFKKQJX', -5], 'WAFFLES'],
            ],
        ],
        'generateHashtag' => [
            'title' => 'The Hashtag Generator',
            'summary' => 'Convierte una frase en un hashtag, o devuelve false si queda vacío o pasa de 140 caracteres.',
            'kyu' => 5,
            'kata' => '52449b062fb80683ec000024',
            'examples' => [
                [['codewars is nice'], '#CodewarsIsNice'],
                [[''], false],
                [[str_repeat('a', 140)], false],
            ],
        ],
        'toCamelCase' => [
            'title' => 'Convert string to camel case',
            'summary' => 'Pasa un texto separado por guiones a camelCase.',
            'kyu' => 6,
            'kata' => '517abf86da9663f1d2000003',
            'examples' => [
                [['the-stealth-warrior'], 'theStealthWarrior'],
                [['The_Stealth_Warrior'], 'TheStealthWarrior'],
            ],
        ],
        'alphabet_position' => [
            'title' => 'Replace With Alphabet Position',
            'summary' => 'Cambia cada letra por su posición en el alfabeto e ignora lo demás.',
            'kyu' => 6,
            'kata' => '546f922b54af40e1e90001da',
            'examples' => [
                [['Hola, PHP!'], '8 15 12 1 16 8 16'],
                [["The sunset sets at twelve o' clock."], '20 8 5 19 21 14 19 5 20 19 5 20 19 1 20 20 23 5 12 22 5 15 3 12 15 3 11'],
            ],
        ],
        'duplicate_encode' => [
            'title' => 'Duplicate Encoder',
            'summary' => 'Escribe "(" si la letra aparece una vez y ")" si se repite.',
            'kyu' => 6,
            'kata' => '54b42f9314d9229fd6000d9c',
            'examples' => [
                [['Success'], ')())())'],
                [['din'], '((('],
                [['recede'], '()()()'],
                [['(( @'], '))(('],
            ],
        ],
        'duplicateCount' => [
            'title' => 'Counting Duplicates',
            'summary' => 'Cuenta cuántos caracteres se repiten, sin importar las mayúsculas.',
            'kyu' => 6,
            'kata' => '54bf1c2cd5b56cc47f0007a1',
            'examples' => [
                [['hello world'], 2],
                [['abcde'], 0],
                [['aabBcde'], 2],
            ],
        ],
        'hamming' => [
            'title' => 'Hamming Distance',
            'summary' => 'Cuenta en cuántas posiciones se diferencian dos textos del mismo largo.',
            'kyu' => 6,
            'kata' => '5410c0e6a0e736cf5b000e69',
            'examples' => [
                [['espresso', 'Expresso'], 2],
                [['I like turtles', 'I like turkeys'], 3],
                [['Hello World', 'Hello World'], 0],
            ],
        ],
        'likes' => [
            'title' => 'Who likes it?',
            'summary' => 'Arma el texto de "me gusta" según cuántas personas reaccionaron.',
            'kyu' => 6,
            'kata' => '5266876b8f4bf2da9b000362',
            'examples' => [
                [[['Alex', 'Jacob', 'Mark', 'Max']], 'Alex, Jacob and 2 others like this'],
                [[[]], 'no one likes this'],
                [[['Peter']], 'Peter likes this'],
                [[['Jacob', 'Alex']], 'Jacob and Alex like this'],
                [[['Max', 'John', 'Mark']], 'Max, John and Mark like this'],
            ],
        ],
        'longestConsec' => [
            'title' => 'Consecutive strings',
            'summary' => 'Une k textos seguidos y devuelve la primera unión más larga.',
            'kyu' => 6,
            'kata' => '56a5d994ac971f1ac500003e',
            'examples' => [
                [[['zone', 'abigail', 'theta'], 2], 'abigailtheta'],
                [[['tree', 'foling', 'trashy', 'blue'], 2], 'folingtrashy'],
                [[['ejjjjmmtthh', 'zxxuueeg', 'aanlljrrrxx', 'dqqqaaabbb', 'oocccffuucccjjjkkkjyyyeehh'], 1], 'oocccffuucccjjjkkkjyyyeehh'],
            ],
        ],
    ],
    'Números' => [
        'human_readable' => [
            'title' => 'Human Readable Time',
            'summary' => 'Convierte segundos al formato HH:MM:SS.',
            'kyu' => 5,
            'kata' => '52685f7382004e774f0001f7',
            'examples' => [
                [[86399], '23:59:59'],
                [[0], '00:00:00'],
                [[359999], '99:59:59'],
            ],
        ],
        'rgb' => [
            'title' => 'RGB To Hex Conversion',
            'summary' => 'Convierte un color RGB a hexadecimal y corrige los valores fuera de rango.',
            'kyu' => 5,
            'kata' => '513e08acc600c94f01000001',
            'swatch' => true,
            'examples' => [
                [[148, 0, 211], '9400D3'],
                [[255, 255, 300], 'FFFFFF'],
                [[-20, 0, 0], '000000'],
            ],
        ],
        'beeramid' => [
            'title' => 'Beeramid',
            'summary' => 'Calcula cuántos niveles completos tiene la pirámide de latas que alcanza con un bono.',
            'kyu' => 5,
            'kata' => '51e04f6b544cf3f6550000c1',
            'examples' => [
                [[1500, 2], 12],
                [[5000, 3], 16],
            ],
        ],
        'going' => [
            'title' => 'Going to zero or to infinity?',
            'summary' => 'Suma los factoriales hasta n y los divide entre n!, sin desbordar con números grandes.',
            'kyu' => 5,
            'kata' => '55a29405bc7d2efaff00007c',
            'examples' => [
                [[200], '1.005025'],
                [[5], '1.275'],
            ],
        ],
        'persistence' => [
            'title' => 'Persistent Bugger.',
            'summary' => 'Cuenta cuántas veces se multiplican los dígitos hasta quedar en uno solo.',
            'kyu' => 6,
            'kata' => '55bf01e5a717a0d57e0000ec',
            'examples' => [
                [[999], 4],
                [[39], 3],
                [[4], 0],
            ],
        ],
        'digPow' => [
            'title' => 'Playing with digits',
            'summary' => 'Eleva cada dígito a potencias seguidas y revisa si la suma es múltiplo del número.',
            'kyu' => 6,
            'kata' => '5552101f47fc5178b1000050',
            'examples' => [
                [[695, 2], 2],
                [[89, 1], 1],
                [[92, 1], -1],
                [[46288, 3], 51],
            ],
        ],
        'narcissistic' => [
            'title' => 'Does my number look big in this?',
            'summary' => 'Dice si un número es igual a la suma de sus dígitos elevados a la cantidad de dígitos.',
            'kyu' => 6,
            'kata' => '5287e858c6b5a9678200083c',
            'examples' => [
                [[153], true],
                [[1652], false],
            ],
        ],
        'multiplesOf3Or5' => [
            'title' => 'Multiples of 3 or 5',
            'summary' => 'Suma los múltiplos de 3 o 5 menores que un número.',
            'kyu' => 6,
            'kata' => '514b92a657cdc65150000006',
            'examples' => [
                [[10], 23],
                [[20], 78],
            ],
        ],
        'dashatize' => [
            'title' => 'Dashatize it',
            'summary' => 'Pone guiones alrededor de cada dígito impar.',
            'kyu' => 6,
            'kata' => '58223370aef9fc03fd000071',
            'examples' => [
                [[974302], '9-7-4-3-02'],
                [[274], '2-7-4'],
                [[6815], '68-1-5'],
            ],
        ],
    ],
    'Listas' => [
        'moveZeros' => [
            'title' => 'Moving Zeros To The End',
            'summary' => 'Mueve los ceros al final sin cambiar el orden de lo demás.',
            'kyu' => 5,
            'kata' => '52597aa56021e91c93000cb0',
            'examples' => [
                [[[1, 2, 0, 1, 0, 1, 0, 3, 0, 1]], [1, 2, 1, 1, 3, 1, 0, 0, 0, 0]],
            ],
        ],
        'sortArray' => [
            'title' => 'Sort the odd',
            'summary' => 'Ordena los impares y deja los pares en su lugar.',
            'kyu' => 6,
            'kata' => '578aa45ee9fd15ff4600090d',
            'examples' => [
                [[[5, 8, 6, 3, 4]], [3, 8, 6, 5, 4]],
                [[[7, 1]], [1, 7]],
                [[[9, 8, 7, 6, 5, 4, 3, 2, 1, 0]], [1, 8, 3, 6, 5, 4, 7, 2, 9, 0]],
            ],
        ],
        'find_even_index' => [
            'title' => 'Equal Sides Of An Array',
            'summary' => 'Busca la posición donde ambos lados de la lista suman lo mismo.',
            'kyu' => 6,
            'kata' => '5679aa472b8f57fb8c000047',
            'examples' => [
                [[[1, 2, 3, 4, 3, 2, 1]], 3],
                [[[1, 100, 50, -51, 1, 1]], 1],
                [[[20, 10, -80, 10, 10, 15, 35]], 0],
                [[[1, 2, 3]], -1],
            ],
        ],
        'find_uniq' => [
            'title' => 'Find the unique number',
            'summary' => 'Encuentra el único número diferente de la lista.',
            'kyu' => 6,
            'kata' => '585d7d5adb20cf33cb000235',
            'examples' => [
                [[[0, 0, 0.55, 0, 0]], 0.55],
                [[[1, 1, 1, 2, 1, 1]], 2],
            ],
        ],
        'arrayDiff' => [
            'title' => 'Array.diff',
            'summary' => 'Quita de una lista todos los valores que están en la otra.',
            'kyu' => 6,
            'kata' => '523f5d21c841566fde000009',
            'examples' => [
                [[[1, 2, 2, 3], [2]], [1, 3]],
                [[[1, 2], [1]], [2]],
                [[[], [1, 2]], []],
            ],
        ],
        'uniqueInOrder' => [
            'title' => 'Unique In Order',
            'summary' => 'Quita los elementos iguales que están juntos y conserva el orden.',
            'kyu' => 6,
            'kata' => '54e6533c92449cc251001667',
            'examples' => [
                [['ABBCcAD'], ['A', 'B', 'C', 'c', 'A', 'D']],
                [['AAAABBBCCDAABBB'], ['A', 'B', 'C', 'D', 'A', 'B']],
                [[[1, 2, 2, 3, 3]], [1, 2, 3]],
                [[['a', 'b', 'b']], ['a', 'b']],
            ],
        ],
        'createPhoneNumber' => [
            'title' => 'Create Phone Number',
            'summary' => 'Une diez dígitos con el formato de un teléfono.',
            'kyu' => 6,
            'kata' => '525f50e3b73515a6db000b83',
            'examples' => [
                [[[1, 2, 3, 4, 5, 6, 7, 8, 9, 0]], '(123) 456-7890'],
            ],
        ],
        'tower_builder' => [
            'title' => 'Build Tower',
            'summary' => 'Construye una torre de asteriscos con los pisos que se pidan.',
            'kyu' => 6,
            'kata' => '576757b1df89ecf5bd00073b',
            'drawing' => true,
            'examples' => [
                [[3], ['  *  ', ' *** ', '*****']],
                [[1], ['*']],
            ],
        ],
    ],
];
