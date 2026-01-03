package com.example.my_book.util

object ImageHelper {

    private const val BASE_URL = "http://10.0.2.2/MyBook/public/uploads/"

    fun imageUrl(name: String?): String? {
        if (name.isNullOrBlank()) return null
        return BASE_URL + name
    }
}
