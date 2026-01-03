package com.example.my_book.data.repository

import android.content.Context
import com.example.my_book.data.api.ApiService
import com.example.my_book.data.model.AuthData
import com.example.my_book.util.SecurePrefs
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.withContext

class AuthRepository(
    private val api: ApiService,
    private val ctx: Context
) {

    // ================= LOGIN =================
    suspend fun login(username: String, password: String): Result<AuthData> =
        withContext(Dispatchers.IO) {
            try {
                val res = api.login(username = username, password = password)
                val body = res.body()

                if (res.isSuccessful && body?.token != null && body.user != null) {
                    SecurePrefs.saveToken(ctx, body.token)

                    Result.success(
                        AuthData(
                            token = body.token,
                            user = body.user
                        )
                    )
                } else {
                    Result.failure(Exception(body?.message ?: "Login gagal"))
                }
            } catch (e: Exception) {
                Result.failure(e)
            }
        }

    // ================= REGISTER =================
    suspend fun register(fields: Map<String, String>): Result<AuthData> =
        withContext(Dispatchers.IO) {
            try {
                val res = api.register(fields = fields)
                val body = res.body()

                if (res.isSuccessful && body?.token != null && body.user != null) {
                    SecurePrefs.saveToken(ctx, body.token)

                    Result.success(
                        AuthData(
                            token = body.token,
                            user = body.user
                        )
                    )
                } else {
                    Result.failure(Exception(body?.message ?: "Register gagal"))
                }
            } catch (e: Exception) {
                Result.failure(e)
            }
        }
}
