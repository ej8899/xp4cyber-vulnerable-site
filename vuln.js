//
// vuln.js - Simulated JavaScript file with sensitive data
//
var config = {
  secretKey: "ghp_abcdEFGHijklMNOPqrstUVWXyzaa123456789"
};

$anotherSecretKey = 'gAufF7QlGqxj2olOeQtWmVAfEXqS4kkPQzN45UXC';

console.log("Loaded secret from external JS:", config.secretKey);



// 🚩 Simulated hardcoded credentials
const credentials = {
  username: "admin",
  password: "SuperSecret123!",
  dbConnection: "mysql://root:rootpass@localhost:3306/insecure_db",
  apiToken: "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.fakepayload.sig"
};

console.log("Fake credentials loaded:", credentials);

// Simulate use of credentials
function connectToInsecureService() {
  console.log("Connecting with:", credentials.username, credentials.password);
}

connectToInsecureService();
