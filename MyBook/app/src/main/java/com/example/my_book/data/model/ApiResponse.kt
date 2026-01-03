package com.example.my_book.data.model

data class ApiResponse<T>(
    val message: String?,
    val data: T?
)