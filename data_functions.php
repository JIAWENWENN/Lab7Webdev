<?php
require_once 'db_connection.php';

/**
 * Lab #7 Data Functions
 * Uses actual data from statistics.gov.my
 * Domestic Visitors & Tourists Expenditure 2011
 */

/**
 * Fetch all domestic visitors expenditure data
 * Source: Table 1 - Components of expenditure by domestic visitors, 2011
 * @return array Array containing all expenditure records
 */
function getVisitorsExpenditureData() {
    $query = "SELECT component_name, amount, percentage, category 
              FROM domestic_visitors_expenditure 
              ORDER BY id ASC";
    return executeQuery($query);
}

/**
 * Fetch all domestic tourists expenditure data
 * Source: Table 2 - Components of expenditure by domestic tourists, 2011
 * @return array Array containing all expenditure records
 */
function getTouristsExpenditureData() {
    $query = "SELECT component_name, amount, percentage, category 
              FROM domestic_tourists_expenditure 
              ORDER BY id ASC";
    return executeQuery($query);
}

/**
 * Get data formatted for grouped bar chart
 * @param string $table_name The table to fetch data from
 * @return array Formatted data for Chart.js
 */
function getBarChartData($table_name = 'domestic_visitors_expenditure') {
    $data = executeQuery("SELECT component_name, amount FROM $table_name ORDER BY id ASC");
    
    $labels = [];
    $values = [];
    
    foreach ($data as $row) {
        $labels[] = $row['component_name'];
        $values[] = (float)$row['amount'];
    }
    
    return [
        'labels' => $labels,
        'values' => $values,
        'table' => $table_name
    ];
}

/**
 * Get data formatted for pie/doughnut chart
 * @param string $table_name The table to fetch data from
 * @return array Formatted data for Chart.js
 */
function getPieChartData($table_name = 'domestic_visitors_expenditure') {
    $data = executeQuery("SELECT component_name, percentage FROM $table_name ORDER BY id ASC");
    
    $labels = [];
    $percentages = [];
    
    foreach ($data as $row) {
        $labels[] = $row['component_name'];
        $percentages[] = (float)$row['percentage'];
    }
    
    return [
        'labels' => $labels,
        'values' => $percentages,
        'table' => $table_name
    ];
}

/**
 * Get combined data for comparison chart
 * @return array Contains both visitors and tourists data
 */
function getCombinedChartData() {
    $visitors = getBarChartData('domestic_visitors_expenditure');
    $tourists = getBarChartData('domestic_tourists_expenditure');
    
    return [
        'visitors' => $visitors,
        'tourists' => $tourists
    ];
}

/**
 * Get total expenditure for comparison
 * @param string $table_name The table to fetch data from
 * @return float Total expenditure amount
 */
function getTotalExpenditure($table_name) {
    $query = "SELECT SUM(amount) as total FROM $table_name";
    $result = executeQuery($query);
    return $result[0]['total'] ?? 0;
}
?>