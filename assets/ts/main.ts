/**
 * Main TypeScript
 * THEME_NAME
 *
 * @package THEME_NAME
 */

console.log("THEME_NAME loaded");

// You can add your custom TypeScript here
function greet(name: string): string {
  return `Hello, ${name}!`;
}

console.log(greet("World"));

type User = {
  id: number;
  name: string;
  email: string;
};

const user: User = {
  id: 1,
  name: "John Doe",
  email: "email@example.com",
};

console.log(user);
