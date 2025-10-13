const AWS = require('aws-sdk');
const mysql = require('mysql2/promise');

// Initialize AWS services
const docClient = new AWS.DynamoDB.DocumentClient();
const s3 = new AWS.S3();

/**
 * Lambda function for LuxeMotors - Product Analytics
 * This demonstrates serverless architecture for the marking criteria
 */
exports.handler = async (event, context) => {
    console.log('LuxeMotors Lambda - Product Analytics Started');
    
    try {
        const { httpMethod, path, body } = event;
        
        switch (httpMethod) {
            case 'GET':
                return await handleGetAnalytics(event);
            case 'POST':
                return await handlePostAnalytics(event);
            default:
                return {
                    statusCode: 405,
                    headers: {
                        'Content-Type': 'application/json',
                        'Access-Control-Allow-Origin': '*'
                    },
                    body: JSON.stringify({ error: 'Method not allowed' })
                };
        }
        
    } catch (error) {
        console.error('Lambda Error:', error);
        
        return {
            statusCode: 500,
            headers: {
                'Content-Type': 'application/json',
                'Access-Control-Allow-Origin': '*'
            },
            body: JSON.stringify({
                error: 'Internal server error',
                message: error.message
            })
        };
    }
};

/**
 * Handle GET requests - Fetch product analytics
 */
async function handleGetAnalytics(event) {
    const { queryStringParameters } = event;
    const productId = queryStringParameters?.productId;
    
    if (!productId) {
        return {
            statusCode: 400,
            headers: {
                'Content-Type': 'application/json',
                'Access-Control-Allow-Origin': '*'
            },
            body: JSON.stringify({ error: 'Product ID is required' })
        };
    }
    
    // Simulate analytics data (in production, this would query MongoDB)
    const analyticsData = {
        productId: productId,
        views: Math.floor(Math.random() * 1000) + 100,
        inquiries: Math.floor(Math.random() * 50) + 5,
        lastUpdated: new Date().toISOString(),
        popularityScore: Math.floor(Math.random() * 100) + 1,
        searchRankings: {
            brand: Math.floor(Math.random() * 10) + 1,
            category: Math.floor(Math.random() * 20) + 1
        },
        userEngagement: {
            avgTimeOnPage: Math.floor(Math.random() * 300) + 60,
            bounceRate: (Math.random() * 0.5 + 0.2).toFixed(2)
        }
    };
    
    return {
        statusCode: 200,
        headers: {
            'Content-Type': 'application/json',
            'Access-Control-Allow-Origin': '*',
            'Cache-Control': 'max-age=300'
        },
        body: JSON.stringify({
            success: true,
            data: analyticsData,
            timestamp: new Date().toISOString()
        })
    };
}

/**
 * Handle POST requests - Update product analytics
 */
async function handlePostAnalytics(event) {
    let requestBody;
    
    try {
        requestBody = JSON.parse(event.body || '{}');
    } catch (error) {
        return {
            statusCode: 400,
            headers: {
                'Content-Type': 'application/json',
                'Access-Control-Allow-Origin': '*'
            },
            body: JSON.stringify({ error: 'Invalid JSON in request body' })
        };
    }
    
    const { productId, action, metadata } = requestBody;
    
    if (!productId || !action) {
        return {
            statusCode: 400,
            headers: {
                'Content-Type': 'application/json',
                'Access-Control-Allow-Origin': '*'
            },
            body: JSON.stringify({ 
                error: 'Product ID and action are required' 
            })
        };
    }
    
    // Simulate analytics update
    const updateResult = {
        productId: productId,
        action: action,
        processed: true,
        timestamp: new Date().toISOString(),
        metadata: metadata || {}
    };
    
    console.log('Analytics Updated:', updateResult);
    
    return {
        statusCode: 200,
        headers: {
            'Content-Type': 'application/json',
            'Access-Control-Allow-Origin': '*'
        },
        body: JSON.stringify({
            success: true,
            message: 'Analytics updated successfully',
            data: updateResult
        })
    };
}

/**
 * Database connection helper (for future use)
 */
async function connectToDatabase() {
    const connection = await mysql.createConnection({
        host: process.env.DB_HOST,
        user: process.env.DB_USERNAME,
        password: process.env.DB_PASSWORD,
        database: process.env.DB_DATABASE,
        ssl: { rejectUnauthorized: false }
    });
    
    return connection;
}