package com.example.my_book.util

import okhttp3.MediaType.Companion.toMediaType
import okhttp3.MultipartBody
import okhttp3.RequestBody
import okhttp3.RequestBody.Companion.asRequestBody
import okhttp3.RequestBody.Companion.toRequestBody
import java.io.File

object MultipartHelper {

    fun filePart(name: String, file: File): MultipartBody.Part {
        val req = file.asRequestBody("image/*".toMediaType())
        return MultipartBody.Part.createFormData(name, file.name, req)
    }

    fun stringPart(value: String): RequestBody {
        return value.toRequestBody("text/plain".toMediaType())
    }
}
