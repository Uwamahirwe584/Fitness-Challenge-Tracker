# Fitness Challenge Tracker - Setup Guide

## Prerequisites
*   Apache Tomcat 10.1+
*   MySQL Server 8.0+
*   Java JDK 17+
*   MySQL Connector/J (JDBC Driver)

## Setup Instructions

### 1. Database Configuration
1. Open your MySQL client (e.g., Workbench or CLI).
2. Execute the script in `documentation/DatabaseDesign.md`.
3. Update `src/main/java/com/fitness/util/DBConnection.java` with your MySQL `username` and `password`.

### 2. Project Compilation
Since this is a standard Java Web project:
1. Compile the Java source files in `src/main/java/` and place the `.class` files into `webapp/WEB-INF/classes/`.
2. Add the MySQL JDBC driver JAR to `webapp/WEB-INF/lib/`.

### 3. Deployment on Tomcat
1. Copy the contents of the `webapp` folder to the `webapps/Fitness Challenge Tracker` directory of your Tomcat installation.
2. Start or Restart the Tomcat server.
3. Access the application at: `http://localhost:8080/Fitness Challenge Tracker/`

## Project Structure
*   `documentation/`: Contains all mandatory reports and diagrams.
*   `src/`: Java source code (MVC Architecture).
*   `webapp/`: Web resources (JSP, CSS, WEB-INF).
*   `webapp/views/`: Main JSP pages for the front end.
